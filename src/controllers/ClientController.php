<?php
/**
 * Client Controller for MSP Preventivi
 * Handles CRUD operations for clients
 */

class ClientController {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Helper methods for database operations
    private function dbFetch($sql, $params = []) {
        return dbFetch($sql, $params);
    }

    private function dbFetchAll($sql, $params = []) {
        return dbFetchAll($sql, $params);
    }

    private function dbQuery($sql, $params = []) {
        return dbQuery($sql, $params);
    }

    private function dbInsert($sql, $params = []) {
        return dbInsert($sql, $params);
    }

    public function index() {
        requireLogin();

        $page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
        $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
        $per_page = 10;
        $offset = ($page - 1) * $per_page;

        // Build query
        $where_clause = '';
        $params = [];

        if (!empty($search)) {
            $where_clause = "WHERE company_name LIKE ? OR contact_person LIKE ? OR email LIKE ?";
            $search_param = "%{$search}%";
            $params = [$search_param, $search_param, $search_param];
        }

        // Get total count
        $count_query = "SELECT COUNT(*) as total FROM clients {$where_clause}";
        $total = $this->dbFetch($count_query, $params)['total'];
        $total_pages = ceil($total / $per_page);

        // Get clients
        $query = "SELECT * FROM clients {$where_clause} ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $per_page;
        $params[] = $offset;

        $clients = $this->dbFetchAll($query, $params);

        include 'src/views/clients/index.php';
    }

    public function create() {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include 'src/views/clients/create.php';
            return;
        }

        // Validate CSRF token
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            logActivity('csrf_failed', "Action: create_client, IP: {$_SERVER['REMOTE_ADDR']}, User-Agent: {$_SERVER['HTTP_USER_AGENT']}, Session ID: " . session_id());
            $error = "Token di sicurezza non valido";
            include 'src/views/clients/create.php';
            return;
        }

        // Validate and sanitize input
        $data = $this->validateClientData($_POST);

        if (empty($data['errors'])) {
            // Insert client
            $query = "INSERT INTO clients (company_name, contact_person, email, phone, address, city, postal_code, notes, created_at, updated_at)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)";

            $params = [
                $data['company_name'],
                $data['contact_person'],
                $data['email'],
                $data['phone'],
                $data['address'],
                $data['city'],
                $data['postal_code'],
                $data['notes']
            ];

            $client_id = $this->dbInsert($query, $params);

            if ($client_id) {
                logActivity('client_created', "Client ID: {$client_id}, Company: {$data['company_name']}");
                header('Location: index.php?page=clients&success=Cliente creato con successo');
                exit;
            } else {
                $error = "Errore durante la creazione del cliente";
            }
        }

        include 'src/views/clients/create.php';
    }

    public function edit() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: index.php?page=clients');
            exit;
        }

        // Get client
        $client = $this->dbFetch("SELECT * FROM clients WHERE id = ?", [$id]);

        if (!$client) {
            header('Location: index.php?page=clients');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            include 'src/views/clients/edit.php';
            return;
        }

        // Validate CSRF token
        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            logActivity('csrf_failed', "Action: edit_client, ID: {$id}");
            $error = "Token di sicurezza non valido";
            include 'src/views/clients/edit.php';
            return;
        }

        // Validate and sanitize input
        $data = $this->validateClientData($_POST);

        if (empty($data['errors'])) {
            // Update client
            $query = "UPDATE clients SET
                      company_name = ?, contact_person = ?, email = ?, phone = ?,
                      address = ?, city = ?, postal_code = ?, notes = ?, updated_at = CURRENT_TIMESTAMP
                      WHERE id = ?";

            $params = [
                $data['company_name'],
                $data['contact_person'],
                $data['email'],
                $data['phone'],
                $data['address'],
                $data['city'],
                $data['postal_code'],
                $data['notes'],
                $id
            ];

            $result = $this->dbQuery($query, $params);

            if ($result) {
                logActivity('client_updated', "Client ID: {$id}, Company: {$data['company_name']}");
                header('Location: index.php?page=clients&success=Cliente aggiornato con successo');
                exit;
            } else {
                $error = "Errore durante l'aggiornamento del cliente";
            }
        }

        include 'src/views/clients/edit.php';
    }

    public function delete() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: index.php?page=clients');
            exit;
        }

        // Check if client has quotes
        $quote_count = $this->dbFetch("SELECT COUNT(*) as count FROM quotes WHERE client_id = ?", [$id])['count'];

        if ($quote_count > 0) {
            header('Location: index.php?page=clients&error=Impossibile eliminare il cliente: ha preventivi associati');
            exit;
        }

        // Delete client
        $result = $this->dbQuery("DELETE FROM clients WHERE id = ?", [$id]);

        if ($result) {
            logActivity('client_deleted', "Client ID: {$id}");
            header('Location: index.php?page=clients&success=Cliente eliminato con successo');
        } else {
            header('Location: index.php?page=clients&error=Errore durante l\'eliminazione del cliente');
        }
        exit;
    }

    public function view() {
        requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            header('Location: index.php?page=clients');
            exit;
        }

        // Get client
        $client = $this->dbFetch("SELECT * FROM clients WHERE id = ?", [$id]);

        if (!$client) {
            header('Location: index.php?page=clients');
            exit;
        }

        // Get client's quotes
        $quotes = $this->dbFetchAll(
            "SELECT id, quote_number, total_monthly, status, created_at FROM quotes WHERE client_id = ? ORDER BY created_at DESC",
            [$id]
        );

        include 'src/views/clients/view.php';
    }

    private function validateClientData($post_data) {
        $data = [];
        $errors = [];

        // Required fields
        $required_fields = ['company_name', 'contact_person', 'email'];
        foreach ($required_fields as $field) {
            $value = sanitizeInput($post_data[$field] ?? '');
            if (empty($value)) {
                $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' è obbligatorio';
            } else {
                $data[$field] = $value;
            }
        }

        // Optional fields
        $optional_fields = ['phone', 'address', 'city', 'postal_code', 'notes'];
        foreach ($optional_fields as $field) {
            $data[$field] = sanitizeInput($post_data[$field] ?? '');
        }

        // Email validation
        if (!empty($data['email']) && !validateEmail($data['email'])) {
            $errors['email'] = 'Indirizzo email non valido';
        }

        // Phone validation
        if (!empty($data['phone']) && !validatePhone($data['phone'])) {
            $errors['phone'] = 'Numero di telefono non valido';
        }

        $data['errors'] = $errors;
        return $data;
    }
}
?>