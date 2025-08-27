<?php
/**
 * MSP Preventivi - Configuration File
 */

// Prevent multiple inclusions
if (defined('CONFIG_LOADED')) {
    return;
}
define('CONFIG_LOADED', true);

// Database configuration
define('DB_PATH', __DIR__ . '/../database/msp_bulltech.db');
define('DB_DSN', 'sqlite:' . DB_PATH);

// Application settings
define('APP_NAME', 'MSP Preventivi - Bulltech');
define('APP_VERSION', '1.0.0');
define('COMPANY_NAME', 'Bulltech Informatica Srl');
define('COMPANY_ADDRESS', 'Viale Risorgimento 32, Vimercate (MB)');
define('COMPANY_WEBSITE', 'bulltech.it');

// MSP Contract Prices (monthly)
define('MSP_BASIC_PRICE', 49);
define('MSP_MEDIUM_PRICE', 99);
define('MSP_PREMIUM_PRICE', 149);

// RMM Cost per device
define('RMM_COST_PER_DEVICE', 3);

// Device Points Configuration
$device_points = [
    'PC' => 15,
    'Server' => 35,
    'Host' => 40,
    'NAS' => 5,
    'Firewall' => 10,
    'Switch' => 10,
    'WiFi' => 5
];

// Hour Package Configuration (hours => discount_percentage)
$hour_packages = [
    10 => 0,   // No discount
    20 => 5,   // 5% discount
    30 => 10,  // 10% discount
    40 => 15,  // 15% discount
    50 => 20,  // 20% discount
    60 => 25,  // 25% discount
    80 => 30,  // 30% discount
    100 => 35  // 35% discount
];

// Hourly Rate (EUR per hour)
define('HOURLY_RATE', 60);

// Security settings
define('SESSION_LIFETIME', 3600 * 8); // 8 hours
define('PASSWORD_MIN_LENGTH', 8);

// Error reporting (set to false in production)
define('DEBUG_MODE', false);

// Timezone
date_default_timezone_set('Europe/Rome');

// Make configuration variables available globally
$GLOBALS['device_points'] = $device_points;
$GLOBALS['hour_packages'] = $hour_packages;
?>