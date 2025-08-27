<?php
/**
 * Quote Controller for MSP Preventivi
 * Handles quote management operations
 */

class QuoteController {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function index() {
        requireLogin();

        $page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
        $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
        $status = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';
        $per_page = 10;
        $offset = ($page - 1) * $per_page;

        // Build query
        $where_clause = '';
        $params = [];

        if (!empty($search)) {
            $where_clause = "WHERE q.quote_number LIKE ? OR c.company_name LIKE ?";
            $search_param = "%{$search}%";
            $params = [$search_param, $search_param];
        }

        if (!empty($status)) {
            $where_clause .= ($where_clause ? " AND " : " WHERE ") . "q.status = ?";
            $params[] = $status;
        }

        // Get total count
        $count_query = "SELECT COUNT(*) as total FROM quotes q LEFT JOIN clients c ON q.client_id = c.id {$where_clause}";
        $total = dbFetch($count_query, $params)['total'];
        $total_pages = ceil($total / $per_page);

        // Get quotes
        $query = "SELECT q.*, c.company_name, c.contact_person
                  FROM quotes q
                  LEFT JOIN clients c ON q.client_id = c.id
                  {$where_clause}
                  ORDER BY q.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $per_page;
        $params[] = $offset;

        $quotes = dbFetchAll($query, $params);

        include 'src/views/quotes/index.php';
    }

    public function view() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: index.php?page=quotes');
            exit;
        }

        // Get quote with client info
        $quote = dbFetch("
            SELECT q.*, c.company_name, c.contact_person, c.email, c.phone, c.address, c.city, c.postal_code
            FROM quotes q
            LEFT JOIN clients c ON q.client_id = c.id
            WHERE q.id = ?
        ", [$id]);

        if (!$quote) {
            header('Location: index.php?page=quotes');
            exit;
        }

        // Get quote devices
        $devices = dbFetchAll("
            SELECT qd.*, dt.name, dt.display_name
            FROM quote_devices qd
            LEFT JOIN device_types dt ON qd.device_type_id = dt.id
            WHERE qd.quote_id = ?
        ", [$id]);

        // Get quote services
        $services = dbFetchAll("
            SELECT qs.*, s.name, s.display_name, s.description
            FROM quote_services qs
            LEFT JOIN additional_services s ON qs.service_id = s.id
            WHERE qs.quote_id = ?
        ", [$id]);

        // Get quote hours
        $hours = dbFetch("
            SELECT qh.*, hp.hours, hp.discount_percentage
            FROM quote_hour_packages qh
            LEFT JOIN hour_packages hp ON qh.hour_package_id = hp.id
            WHERE qh.quote_id = ?
        ", [$id]);

        include 'src/views/quotes/view.php';
    }

    public function create() {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // Show quote creation form
            $this->showCreateForm();
            return;
        }

        // Handle quote creation
        $data = $this->validateQuoteData($_POST);

        if (empty($data['errors'])) {
            // Generate quote number
            $quote_number = generateQuoteNumber();

            // Insert quote
            $quote_id = dbInsert("
                INSERT INTO quotes (quote_number, client_id, msp_contract_id, total_monthly, total_annual,
                                  status, valid_until, notes, created_by, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, 'draft', ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
            ", [
                $quote_number,
                $data['client_id'],
                $data['msp_contract_id'] ?? null,
                $data['total_monthly'],
                $data['total_annual'],
                $data['valid_until'],
                $data['notes'],
                $_SESSION['user_id']
            ]);

            if ($quote_id) {
                logActivity('quote_created', "Quote ID: {$quote_id}, Number: {$quote_number}");
                header('Location: index.php?page=quotes&action=view&id=' . $quote_id . '&success=Preventivo creato con successo');
                exit;
            } else {
                $error = "Errore durante la creazione del preventivo";
            }
        }

        $this->showCreateForm($data, isset($error) ? $error : null);
    }

    public function edit() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: index.php?page=quotes');
            exit;
        }

        // Get quote
        $quote = dbFetch("SELECT * FROM quotes WHERE id = ?", [$id]);

        if (!$quote) {
            $_SESSION['error'] = 'Preventivo non trovato o non esistente.';
            header('Location: index.php?page=quotes');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showEditForm($quote);
            return;
        }

        // Handle quote update
        $data = $this->validateQuoteData($_POST);

        if (empty($data['errors'])) {
            $result = dbQuery("
                UPDATE quotes SET
                    client_id = ?, msp_contract_id = ?, total_monthly = ?, total_annual = ?,
                    valid_until = ?, notes = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ", [
                $data['client_id'],
                $data['msp_contract_id'] ?? null,
                $data['total_monthly'],
                $data['total_annual'],
                $data['valid_until'],
                $data['notes'],
                $id
            ]);

            if ($result) {
                logActivity('quote_updated', "Quote ID: {$id}");
                header('Location: index.php?page=quotes&action=view&id=' . $id . '&success=Preventivo aggiornato con successo');
                exit;
            } else {
                $error = "Errore durante l'aggiornamento del preventivo";
            }
        }

        $this->showEditForm($quote, $data, isset($error) ? $error : null);
    }

    public function change_status() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $status = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';

        if (!$id || !in_array($status, ['draft', 'sent', 'accepted', 'rejected'])) {
            http_response_code(400);
            exit;
        }

        $result = dbQuery("UPDATE quotes SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [$status, $id]);

        if ($result) {
            logActivity('quote_status_changed', "Quote ID: {$id}, Status: {$status}");
            http_response_code(200);
        } else {
            http_response_code(500);
        }
        exit;
    }

    public function delete() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: index.php?page=quotes');
            exit;
        }

        // Delete quote (this will cascade delete related records due to foreign keys)
        $result = dbQuery("DELETE FROM quotes WHERE id = ?", [$id]);

        if ($result) {
            logActivity('quote_deleted', "Quote ID: {$id}");
            header('Location: index.php?page=quotes&success=Preventivo eliminato con successo');
        } else {
            header('Location: index.php?page=quotes&error=Errore durante l\'eliminazione del preventivo');
        }
        exit;
    }

    private function showCreateForm($data = null, $error = null) {
        // Get clients for dropdown
        $clients = dbFetchAll("SELECT id, company_name FROM clients ORDER BY company_name");

        // Get MSP contracts
        $contracts = dbFetchAll("SELECT id, name, display_name, monthly_price FROM msp_contracts WHERE is_active = 1");

        include 'src/views/quotes/create.php';
    }

    private function showEditForm($quote, $data = null, $error = null) {
        // Get clients for dropdown
        $clients = dbFetchAll("SELECT id, company_name FROM clients ORDER BY company_name");

        // Get MSP contracts
        $contracts = dbFetchAll("SELECT id, name, display_name, monthly_price FROM msp_contracts WHERE is_active = 1");

        // Merge quote data with form data
        if (!$data) {
            $data = $quote;
        }

        include 'src/views/quotes/edit.php';
    }

    private function validateQuoteData($post_data) {
        $data = [];
        $errors = [];

        // Required fields
        $required_fields = ['client_id'];
        foreach ($required_fields as $field) {
            $value = sanitizeInput($post_data[$field] ?? '');
            if (empty($value)) {
                $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' è obbligatorio';
            } else {
                $data[$field] = $value;
            }
        }

        // Optional fields
        $optional_fields = ['msp_contract_id', 'total_monthly', 'total_annual', 'valid_until', 'notes'];
        foreach ($optional_fields as $field) {
            $data[$field] = sanitizeInput($post_data[$field] ?? '');
        }

        // Set defaults
        if (empty($data['total_monthly'])) $data['total_monthly'] = 0;
        if (empty($data['total_annual'])) $data['total_annual'] = 0;
        if (empty($data['valid_until'])) $data['valid_until'] = getQuoteValidUntil();

        // Validate client exists
        if (!empty($data['client_id'])) {
            $client = dbFetch("SELECT id FROM clients WHERE id = ?", [$data['client_id']]);
            if (!$client) {
                $errors['client_id'] = 'Cliente non valido';
            }
        }

        $data['errors'] = $errors;
        return $data;
    }
}
?>