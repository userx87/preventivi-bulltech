<?php
/**
 * Utility functions for MSP Preventivi system
 */

// Authentication functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php?page=login');
        exit;
    }
}

function logout() {
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

// Security functions
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Validation functions
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[\+]?[0-9\s\-\(\)]{8,20}$/', $phone);
}

function validateRequired($value) {
    return !empty(trim($value));
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return trim(strip_tags($data));
}

// Business logic functions
function calculateDevicePoints($devices) {
    global $device_points;
    $total_points = 0;

    foreach ($devices as $device_type => $quantity) {
        if (isset($device_points[$device_type]) && $quantity > 0) {
            $total_points += $device_points[$device_type] * $quantity;
        }
    }

    return $total_points;
}

function calculateHourPackageCost($hours) {
    global $hour_packages;
    $base_cost = $hours * HOURLY_RATE;

    $discount = 0;
    if (isset($hour_packages[$hours])) {
        $discount = $hour_packages[$hours];
    }

    return $base_cost * (1 - $discount / 100);
}

function calculateMSPContractCost($contract_id, $devices = []) {
    $db = getDB();

    // Get contract price
    $contract = $db->query("SELECT monthly_price FROM msp_contracts WHERE id = ?", [$contract_id])->fetch();
    if (!$contract) return 0;

    $base_cost = $contract['monthly_price'];

    // Add RMM costs for Medium and Premium contracts
    if ($contract_id >= 2) { // Medium and Premium
        $rmm_devices = 0;
        foreach (['PC', 'Server'] as $device_type) {
            if (isset($devices[$device_type])) {
                $rmm_devices += $devices[$device_type];
            }
        }
        $base_cost += $rmm_devices * RMM_COST_PER_DEVICE;
    }

    return $base_cost;
}

// UI helper functions
function showMessage($message, $type = 'info') {
    $classes = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];

    $class = isset($classes[$type]) ? $classes[$type] : 'alert-info';

    return "<div class='alert {$class} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

function renderTemplate($template, $data = []) {
    extract($data);
    ob_start();
    include "src/views/{$template}.php";
    return ob_get_clean();
}

// Date and time functions
function formatDate($date, $format = 'd/m/Y') {
    // Check for null or empty date values
    if (is_null($date) || empty($date)) {
        return ''; // Return empty string for null/empty dates
    }
    return date($format, strtotime($date));
}

function getCurrentDate() {
    return date('Y-m-d');
}

function getQuoteValidUntil() {
    return date('Y-m-d', strtotime('+30 days'));
}

// File operations
function ensureDirectoryExists($path) {
    if (!file_exists($path)) {
        mkdir($path, 0755, true);
    }
}

function logActivity($action, $details = '') {
    $log_file = __DIR__ . '/../../logs/activity.log';
    ensureDirectoryExists(dirname($log_file));

    $timestamp = date('Y-m-d H:i:s');
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'guest';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $log_entry = "[{$timestamp}] User:{$user_id} IP:{$ip} Action:{$action} Details:{$details}\n";
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}
?>