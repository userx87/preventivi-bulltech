<?php
/**
  * Wizard Controller for MSP Preventivi
  * Handles the 6-step quote creation wizard
  */

class WizardController {
    private $db;
    private $currentStep = 1;
    private $wizardData = [];

    public function __construct() {
        $this->db = getDB();
        $this->loadWizardData();
    }

    public function index() {
        requireLogin();

        // Initialize wizard if not started
        if (!isset($_SESSION['wizard_started'])) {
            $this->initializeWizard();
        }

        // Show current step
        $this->showStep($this->currentStep);
    }

    public function next() {
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=wizard');
            exit;
        }

        // Validate CSRF token
        error_log("[WIZARD_DEBUG] Step {$this->currentStep} - Validating CSRF token");
        error_log("[WIZARD_DEBUG] Step {$this->currentStep} - POST csrf_token: " . ($_POST['csrf_token'] ?? 'NOT_SET'));
        error_log("[WIZARD_DEBUG] Step {$this->currentStep} - SESSION csrf_token: " . ($_SESSION['csrf_token'] ?? 'NOT_SET'));

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            error_log("[WIZARD_DEBUG] Step {$this->currentStep} - CSRF TOKEN VALIDATION FAILED!");
            logActivity('csrf_failed', "Action: wizard_next, Step: {$this->currentStep}");
            $this->showStep($this->currentStep, 'Token di sicurezza non valido');
            return;
        }
        error_log("[WIZARD_DEBUG] Step {$this->currentStep} - CSRF token validation PASSED");

        $this->loadWizardData();

        // Debug logging
        error_log("[WIZARD_DEBUG] Step {$this->currentStep}: Processing next action");
        error_log("[WIZARD_DEBUG] Current wizard data: " . json_encode($this->wizardData));
        error_log("[WIZARD_DEBUG] POST data keys: " . json_encode(array_keys($_POST)));
        error_log("[WIZARD_DEBUG] POST data values: " . json_encode($_POST));
        error_log("[WIZARD_DEBUG] Session wizard_step: " . ($_SESSION['wizard_step'] ?? 'NOT_SET'));
        error_log("[WIZARD_DEBUG] Session wizard_data exists: " . (isset($_SESSION['wizard_data']) ? 'YES' : 'NO'));

        $processResult = $this->processStep($this->currentStep);

        if ($processResult) {
            $originalStep = $this->currentStep;
            $this->currentStep++;

            error_log("[WIZARD_DEBUG] Step navigation: {$originalStep} -> {$this->currentStep}");

            if ($this->currentStep > 6) {
                // Wizard completed, create quote
                error_log("[WIZARD_DEBUG] Wizard completed, creating quote");
                $this->createQuote();
                return;
            }

            $this->saveWizardData();
            error_log("[WIZARD_DEBUG] Step {$this->currentStep}: Data saved successfully");

            // Additional validation after step 3 (devices)
            if ($originalStep == 3) {
                error_log("[WIZARD_DEBUG] Validating step 3 completion");
                if (empty($this->wizardData['devices']) && $this->wizardData['msp_contract_id']) {
                    error_log("[WIZARD_DEBUG] WARNING: Step 3 completed but no devices configured!");
                }
            }
        } else {
            error_log("[WIZARD_DEBUG] Step {$this->currentStep}: Process step failed - not advancing");
            // Don't advance step if processing failed
            $this->currentStep = max(1, $this->currentStep); // Ensure we don't go below step 1
        }

        $this->showStep($this->currentStep);
    }

    public function previous() {
        requireLogin();

        $this->currentStep = max(1, $this->currentStep - 1);
        $this->showStep($this->currentStep);
    }

    public function cancel() {
        requireLogin();

        $this->clearWizardData();
        header('Location: index.php?page=quotes');
        exit;
    }

    private function initializeWizard() {
        $_SESSION['wizard_started'] = true;
        $_SESSION['wizard_step'] = 1;
        $_SESSION['wizard_data'] = [
            'client_id' => null,
            'msp_contract_id' => null,
            'devices' => [],
            'services' => [],
            'hours' => null,
            'notes' => '',
            'valid_until' => getQuoteValidUntil()
        ];
    }

    private function loadWizardData() {
        if (isset($_SESSION['wizard_data'])) {
            $this->wizardData = $_SESSION['wizard_data'];

            // Clean up data to prevent duplicates
            if (isset($this->wizardData['services']) && is_array($this->wizardData['services'])) {
                error_log("[WIZARD_DEBUG] Before array_unique - services count: " . count($this->wizardData['services']));
                error_log("[WIZARD_DEBUG] Services data: " . json_encode($this->wizardData['services']));

                // Use custom deduplication for multidimensional array
                $uniqueServices = [];
                $serviceIds = [];
                foreach ($this->wizardData['services'] as $service) {
                    $serviceId = is_array($service) ? ($service['id'] ?? null) : $service;
                    if ($serviceId && !in_array($serviceId, $serviceIds)) {
                        $uniqueServices[] = $service;
                        $serviceIds[] = $serviceId;
                    }
                }
                $this->wizardData['services'] = $uniqueServices;

                error_log("[WIZARD_DEBUG] After deduplication - services count: " . count($this->wizardData['services']));
            }
            if (isset($this->wizardData['devices']) && is_array($this->wizardData['devices'])) {
                // Ensure devices array doesn't have duplicates by key
                $this->wizardData['devices'] = array_unique($this->wizardData['devices'], SORT_REGULAR);
            }
        }
        if (isset($_SESSION['wizard_step'])) {
            $this->currentStep = $_SESSION['wizard_step'];
        }
    }

    private function saveWizardData() {
        $_SESSION['wizard_data'] = $this->wizardData;
        $_SESSION['wizard_step'] = $this->currentStep;
    }

    private function clearWizardData() {
        unset($_SESSION['wizard_started']);
        unset($_SESSION['wizard_step']);
        unset($_SESSION['wizard_data']);
    }

    private function processStep($step) {
        switch ($step) {
            case 1: // Client Selection
                return $this->processClientStep();
            case 2: // MSP Contract
                return $this->processContractStep();
            case 3: // Devices
                return $this->processDevicesStep();
            case 4: // Additional Services
                return $this->processServicesStep();
            case 5: // Hours & Notes
                return $this->processHoursNotesStep();
            case 6: // Final Summary
                return $this->processFinalSummaryStep();
            default:
                return false;
        }
    }

    private function processClientStep() {
        $client_id = sanitizeInput($_POST['client_id'] ?? '');

        if (empty($client_id)) {
            $this->wizardData['client_id'] = null;
            return false;
        }

        // Verify client exists
        $client = dbFetch("SELECT id FROM clients WHERE id = ?", [$client_id]);
        if (!$client) {
            return false;
        }

        $this->wizardData['client_id'] = $client_id;
        return true;
    }

    private function processContractStep() {
        $contract_id = sanitizeInput($_POST['msp_contract_id'] ?? '');

        if (empty($contract_id)) {
            $this->wizardData['msp_contract_id'] = null;
            return true; // Contract is optional
        }

        // Verify contract exists
        $contract = dbFetch("SELECT id FROM msp_contracts WHERE id = ? AND is_active = 1", [$contract_id]);
        if (!$contract) {
            return false;
        }

        $this->wizardData['msp_contract_id'] = $contract_id;
        return true;
    }

    private function processDevicesStep() {
        error_log("[WIZARD_DEBUG] Step 3 - Starting processDevicesStep");
        $devices = [];

        // Get all device types
        $device_types = dbFetchAll("SELECT id, points FROM device_types WHERE is_active = 1");

        error_log("[WIZARD_DEBUG] Step 3 - Device types count: " . count($device_types));
        error_log("[WIZARD_DEBUG] Step 3 - Device types: " . json_encode($device_types));

        if (empty($device_types)) {
            error_log("[WIZARD_DEBUG] Step 3 - WARNING: No active device types found!");
            return false;
        }

        foreach ($device_types as $device_type) {
            $quantity = (int)($_POST['device_' . $device_type['id']] ?? 0);
            error_log("[WIZARD_DEBUG] Step 3 - Device {$device_type['id']}: quantity = $quantity");

            if ($quantity > 0) {
                // Prevent duplicates by checking if device is already processed
                if (!isset($devices[$device_type['id']])) {
                    $devices[$device_type['id']] = [
                        'quantity' => $quantity,
                        'points' => $device_type['points'] * $quantity
                    ];
                } else {
                    error_log("[WIZARD_DEBUG] Step 3 - WARNING: Device {$device_type['id']} already processed, skipping duplicate");
                }
            }
        }

        error_log("[WIZARD_DEBUG] Step 3 - Processed devices: " . json_encode($devices));
        error_log("[WIZARD_DEBUG] Step 3 - Existing wizard devices before update: " . json_encode($this->wizardData['devices'] ?? []));

        $this->wizardData['devices'] = $devices;

        error_log("[WIZARD_DEBUG] Step 3 - Wizard devices after update: " . json_encode($this->wizardData['devices']));
        return true;
    }

    private function processServicesStep() {
        $services = [];

        // Get all additional services
        $available_services = dbFetchAll("SELECT id FROM additional_services WHERE is_active = 1");

        error_log("[WIZARD_DEBUG] Step 4 - Available services count: " . count($available_services));
        error_log("[WIZARD_DEBUG] Step 4 - Available services IDs: " . json_encode(array_column($available_services, 'id')));

        foreach ($available_services as $service) {
            if (isset($_POST['service_' . $service['id']])) {
                error_log("[WIZARD_DEBUG] Step 4 - Service {$service['id']} selected");

                // Get license count for this service
                $licenses = (int)($_POST['licenses_' . $service['id']] ?? 1);
                $licenses = max(1, $licenses); // Ensure at least 1 license

                error_log("[WIZARD_DEBUG] Step 4 - Service {$service['id']} licenses: $licenses");

                // Prevent duplicates by checking if service is already in array
                $serviceExists = false;
                foreach ($services as $existingService) {
                    if ($existingService['id'] == $service['id']) {
                        $serviceExists = true;
                        break;
                    }
                }

                if (!$serviceExists) {
                    $services[] = [
                        'id' => $service['id'],
                        'licenses' => $licenses
                    ];
                }
            }
        }

        error_log("[WIZARD_DEBUG] Step 4 - Selected services with licenses: " . json_encode($services));

        error_log("[WIZARD_DEBUG] Step 4 - Existing wizard services before update: " . json_encode($this->wizardData['services'] ?? []));

        $this->wizardData['services'] = $services;

        error_log("[WIZARD_DEBUG] Step 4 - Wizard services after update: " . json_encode($this->wizardData['services']));
        return true;
    }

    private function processHoursNotesStep() {
        error_log("[WIZARD_DEBUG] Step 5 - Starting processHoursNotesStep");
        error_log("[WIZARD_DEBUG] Step 5 - POST data: " . json_encode($_POST));

        $hours = sanitizeInput($_POST['hours'] ?? '');
        $notes = sanitizeInput($_POST['notes'] ?? '');
        $valid_until = sanitizeInput($_POST['valid_until'] ?? '');

        error_log("[WIZARD_DEBUG] Step 5 - Processed data - Hours: '$hours', Notes: '$notes', ValidUntil: '$valid_until'");

        $this->wizardData['hours'] = $hours;
        $this->wizardData['notes'] = $notes;
        $this->wizardData['valid_until'] = $valid_until ?: getQuoteValidUntil();

        error_log("[WIZARD_DEBUG] Step 5 - Wizard data after processing: " . json_encode($this->wizardData));

        // Check if we have all required data
        if (empty($this->wizardData['client_id'])) {
            error_log("[WIZARD_DEBUG] Step 5 - ERROR: Missing client_id");
            return false;
        }

        return true;
    }

    private function processFinalSummaryStep() {
        error_log("[WIZARD_DEBUG] Step 6 - Starting processFinalSummaryStep");

        // This step just validates that we have all required data before creating the quote
        if (empty($this->wizardData['client_id'])) {
            error_log("[WIZARD_DEBUG] Step 6 - ERROR: Missing client_id");
            return false;
        }

        // Validate that hours package is selected (optional but recommended)
        if (empty($this->wizardData['hours'])) {
            error_log("[WIZARD_DEBUG] Step 6 - WARNING: No hours package selected");
        }

        error_log("[WIZARD_DEBUG] Step 6 - All validations passed, ready to create quote");
        return true;
    }

    private function createQuote() {
        // Calculate totals
        $totals = $this->calculateQuoteTotals();

        // Generate quote number
        $quote_number = generateQuoteNumber();

        // Insert quote
        $quote_id = dbInsert("
            INSERT INTO quotes (quote_number, client_id, msp_contract_id, total_monthly, total_annual,
                              status, valid_until, notes, created_by, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, 'draft', ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
        ", [
            $quote_number,
            $this->wizardData['client_id'],
            $this->wizardData['msp_contract_id'],
            $totals['monthly'],
            $totals['annual'],
            $this->wizardData['valid_until'],
            $this->wizardData['notes'],
            $_SESSION['user_id']
        ]);

        if ($quote_id) {
            // Insert devices (ensure no duplicates)
            foreach ($this->wizardData['devices'] as $device_type_id => $device_data) {
                // Double-check for duplicates by device_type_id
                $existingDevice = dbFetch("SELECT id FROM quote_devices WHERE quote_id = ? AND device_type_id = ?", [$quote_id, $device_type_id]);
                if (!$existingDevice) {
                    dbInsert("
                        INSERT INTO quote_devices (quote_id, device_type_id, quantity, total_points, created_at)
                        VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
                    ", [
                        $quote_id,
                        $device_type_id,
                        $device_data['quantity'],
                        $device_data['points']
                    ]);
                }
            }

            // Insert services (ensure no duplicates)
            $insertedServices = [];
            foreach ($this->wizardData['services'] as $service_data) {
                $service_id = is_array($service_data) ? $service_data['id'] : $service_data;
                $licenses = is_array($service_data) ? ($service_data['licenses'] ?? 1) : 1;

                // Prevent duplicates
                if (!in_array($service_id, $insertedServices)) {
                    dbInsert("
                        INSERT INTO quote_services (quote_id, service_id, created_at)
                        VALUES (?, ?, CURRENT_TIMESTAMP)
                    ", [$quote_id, $service_id]);
                    $insertedServices[] = $service_id;

                    // Log license information for future database schema update
                    error_log("[WIZARD_DEBUG] Service {$service_id} inserted with {$licenses} licenses");
                }
            }

            // Insert hours package
            if (!empty($this->wizardData['hours'])) {
                $hours_package = dbFetch("SELECT id FROM hour_packages WHERE hours = ? AND is_active = 1", [$this->wizardData['hours']]);
                if ($hours_package) {
                    dbInsert("
                        INSERT INTO quote_hour_packages (quote_id, hour_package_id, created_at)
                        VALUES (?, ?, CURRENT_TIMESTAMP)
                    ", [$quote_id, $hours_package['id']]);
                }
            }

            // Clear wizard data
            $this->clearWizardData();

            // Log activity
            logActivity('quote_created_via_wizard', "Quote ID: {$quote_id}, Number: {$quote_number}");

            // Redirect to quote view
            header('Location: index.php?page=quotes&action=view&id=' . $quote_id . '&success=Preventivo creato con successo tramite wizard');
            exit;
        } else {
            // Error creating quote
            $this->showStep(6, 'Errore durante la creazione del preventivo');
        }
    }

    private function calculateQuoteTotals() {
        $monthly_total = 0;

        // Add MSP contract cost
        if ($this->wizardData['msp_contract_id']) {
            $contract = dbFetch("SELECT monthly_price FROM msp_contracts WHERE id = ?", [$this->wizardData['msp_contract_id']]);
            if ($contract) {
                $monthly_total += $contract['monthly_price'];

                // Add RMM costs for Medium and Premium contracts
                if ($this->wizardData['msp_contract_id'] >= 2) { // Medium and Premium
                    $rmm_devices = 0;
                    foreach (['PC', 'Server'] as $device_type_name) {
                        $device_type = dbFetch("SELECT id FROM device_types WHERE name = ?", [$device_type_name]);
                        if ($device_type && isset($this->wizardData['devices'][$device_type['id']])) {
                            $rmm_devices += $this->wizardData['devices'][$device_type['id']]['quantity'];
                        }
                    }
                    $monthly_total += $rmm_devices * RMM_COST_PER_DEVICE;
                }
            }
        }

        // Add additional services
        foreach ($this->wizardData['services'] as $service_data) {
            $service_id = is_array($service_data) ? $service_data['id'] : $service_data;
            $licenses = is_array($service_data) ? ($service_data['licenses'] ?? 1) : 1;

            $service = dbFetch("SELECT monthly_price FROM additional_services WHERE id = ?", [$service_id]);
            if ($service) {
                $monthly_total += $service['monthly_price'] * $licenses;
            }
        }

        // Add hours package
        if (!empty($this->wizardData['hours'])) {
            $hours_package = dbFetch("SELECT hours, discount_percentage FROM hour_packages WHERE hours = ? AND is_active = 1", [$this->wizardData['hours']]);
            if ($hours_package) {
                $hours_cost = $hours_package['hours'] * HOURLY_RATE;
                $discount = $hours_cost * ($hours_package['discount_percentage'] / 100);
                $monthly_total += ($hours_cost - $discount);
            }
        }

        return [
            'monthly' => $monthly_total,
            'annual' => $monthly_total * 12
        ];
    }

    private function showStep($step, $error = null) {
        $data = [
            'current_step' => $step,
            'wizard_data' => $this->wizardData,
            'error' => $error
        ];

        error_log("[WIZARD_DEBUG] Showing step $step");
        error_log("[WIZARD_DEBUG] Wizard data for step $step: " . json_encode($this->wizardData));

        // Load step-specific data
        switch ($step) {
            case 1:
                $data['clients'] = dbFetchAll("SELECT id, company_name, contact_person FROM clients ORDER BY company_name");
                error_log("[WIZARD_DEBUG] Step 1 - Clients count: " . count($data['clients']));
                break;
            case 2:
                $data['contracts'] = dbFetchAll("SELECT DISTINCT id, name, display_name, monthly_price, description, features FROM msp_contracts WHERE is_active = 1");
                error_log("[WIZARD_DEBUG] Step 2 - Contracts count: " . count($data['contracts']));

                // Check for duplicates in contracts
                $contractIds = array_column($data['contracts'], 'id');
                $uniqueContractIds = array_unique($contractIds);
                if (count($contractIds) !== count($uniqueContractIds)) {
                    error_log("[WIZARD_DEBUG] Step 2 - DUPLICATE CONTRACTS DETECTED!");
                    error_log("[WIZARD_DEBUG] Original contracts: " . json_encode($contractIds));
                    error_log("[WIZARD_DEBUG] Unique contracts: " . json_encode($uniqueContractIds));
                }
                break;
            case 3:
                $data['device_types'] = dbFetchAll("SELECT DISTINCT id, name, display_name, points, description FROM device_types WHERE is_active = 1");
                error_log("[WIZARD_DEBUG] Step 3 - Device types count: " . count($data['device_types']));

                // Check for duplicates in device types
                $deviceIds = array_column($data['device_types'], 'id');
                $uniqueDeviceIds = array_unique($deviceIds);
                if (count($deviceIds) !== count($uniqueDeviceIds)) {
                    error_log("[WIZARD_DEBUG] Step 3 - DUPLICATE DEVICE TYPES DETECTED!");
                    error_log("[WIZARD_DEBUG] Original devices: " . json_encode($deviceIds));
                    error_log("[WIZARD_DEBUG] Unique devices: " . json_encode($uniqueDeviceIds));
                }
                break;
            case 4:
                $data['services'] = dbFetchAll("SELECT DISTINCT id, name, display_name, description, monthly_price, category FROM additional_services WHERE is_active = 1");
                error_log("[WIZARD_DEBUG] Step 4 - Services count: " . count($data['services']));

                // Check for duplicates in services
                $serviceIds = array_column($data['services'], 'id');
                $uniqueServiceIds = array_unique($serviceIds);
                if (count($serviceIds) !== count($uniqueServiceIds)) {
                    error_log("[WIZARD_DEBUG] Step 4 - DUPLICATE SERVICES DETECTED!");
                    error_log("[WIZARD_DEBUG] Original services: " . json_encode($serviceIds));
                    error_log("[WIZARD_DEBUG] Unique services: " . json_encode($uniqueServiceIds));
                }
                break;
            case 5:
                $data['hour_packages'] = dbFetchAll("SELECT id, hours, discount_percentage, description FROM hour_packages WHERE is_active = 1");
                error_log("[WIZARD_DEBUG] Step 5 - Hour packages count: " . count($data['hour_packages']));
                break;
            case 6:
                $data['hour_packages'] = dbFetchAll("SELECT id, hours, discount_percentage, description FROM hour_packages WHERE is_active = 1");
                $data['totals'] = $this->calculateQuoteTotals();
                error_log("[WIZARD_DEBUG] Step 6 - Totals: " . json_encode($data['totals']));
                break;
        }

        // Extract variables for template
        extract($data);

        include 'src/views/wizard/step' . $step . '.php';
    }
}
?>