<?php
/**
 * Database Optimization Script for MSP Preventivi
 * Adds performance indexes and optimizes existing database
 */

require_once 'config/config.php';
require_once 'src/includes/database.php';

echo "=== Database Optimization Script ===\n";
echo "Starting database optimization...\n\n";

$db = getDB();
$start_time = microtime(true);

// Check if database file exists
if (!file_exists(DB_PATH)) {
    echo "Database file does not exist. Please run install.php first.\n";
    exit(1);
}

echo "1. Checking existing indexes...\n";
$existing_indexes = dbFetchAll("SELECT name, tbl_name FROM sqlite_master WHERE type='index' AND name NOT LIKE 'sqlite_%'");

echo "   Found " . count($existing_indexes) . " existing indexes:\n";
foreach ($existing_indexes as $index) {
    echo "   - {$index['name']} on {$index['tbl_name']}\n";
}
echo "\n";

echo "2. Creating performance indexes...\n";

// Define indexes to create
$indexes = [
    'idx_clients_contact_person' => 'CREATE INDEX IF NOT EXISTS idx_clients_contact_person ON clients(contact_person)',
    'idx_clients_email' => 'CREATE INDEX IF NOT EXISTS idx_clients_email ON clients(email)',
    'idx_clients_created_at' => 'CREATE INDEX IF NOT EXISTS idx_clients_created_at ON clients(created_at)',
    'idx_quotes_created_by' => 'CREATE INDEX IF NOT EXISTS idx_quotes_created_by ON quotes(created_by)',
    'idx_users_username' => 'CREATE INDEX IF NOT EXISTS idx_users_username ON users(username)',
    'idx_users_email' => 'CREATE INDEX IF NOT EXISTS idx_users_email ON users(email)',
    'idx_msp_contracts_active' => 'CREATE INDEX IF NOT EXISTS idx_msp_contracts_active ON msp_contracts(is_active)',
    'idx_device_types_active' => 'CREATE INDEX IF NOT EXISTS idx_device_types_active ON device_types(is_active)',
    'idx_additional_services_active' => 'CREATE INDEX IF NOT EXISTS idx_additional_services_active ON additional_services(is_active)',
    'idx_hour_packages_active' => 'CREATE INDEX IF NOT EXISTS idx_hour_packages_active ON hour_packages(is_active)',
    // Composite indexes for common queries
    'idx_quotes_status_created' => 'CREATE INDEX IF NOT EXISTS idx_quotes_status_created ON quotes(status, created_at)',
    'idx_clients_name_contact' => 'CREATE INDEX IF NOT EXISTS idx_clients_name_contact ON clients(company_name, contact_person)',
    'idx_quotes_client_created' => 'CREATE INDEX IF NOT EXISTS idx_quotes_client_created ON quotes(client_id, created_at)'
];

$created_indexes = 0;
foreach ($indexes as $index_name => $create_sql) {
    try {
        $db->exec($create_sql);
        echo "   ✓ Created {$index_name}\n";
        $created_indexes++;
    } catch (Exception $e) {
        echo "   ✗ Failed to create {$index_name}: " . $e->getMessage() . "\n";
    }
}
echo "\n";

echo "3. Optimizing database settings...\n";

// Enable WAL mode for better concurrent access
try {
    $db->exec('PRAGMA journal_mode = WAL');
    echo "   ✓ Enabled WAL mode for better concurrency\n";
} catch (Exception $e) {
    echo "   ✗ Failed to enable WAL mode: " . $e->getMessage() . "\n";
}

// Optimize database pages
try {
    $db->exec('PRAGMA optimize');
    echo "   ✓ Optimized database pages\n";
} catch (Exception $e) {
    echo "   ✗ Failed to optimize database: " . $e->getMessage() . "\n";
}

// Set synchronous mode for better performance (with some risk)
try {
    $db->exec('PRAGMA synchronous = NORMAL');
    echo "   ✓ Set synchronous mode to NORMAL for better performance\n";
} catch (Exception $e) {
    echo "   ✗ Failed to set synchronous mode: " . $e->getMessage() . "\n";
}

echo "\n";

echo "4. Analyzing database statistics...\n";

// Get table statistics
$tables = ['clients', 'quotes', 'users', 'quote_devices', 'quote_services', 'quote_hour_packages'];
foreach ($tables as $table) {
    try {
        $count = dbFetch("SELECT COUNT(*) as count FROM {$table}")['count'];
        echo "   {$table}: {$count} records\n";
    } catch (Exception $e) {
        echo "   {$table}: Error getting count - " . $e->getMessage() . "\n";
    }
}
echo "\n";

echo "5. Checking query performance...\n";

// Test some common queries
$test_queries = [
    'Client search' => "SELECT COUNT(*) FROM clients WHERE company_name LIKE '%test%'",
    'Recent quotes' => "SELECT COUNT(*) FROM quotes WHERE created_at >= date('now', '-30 days')",
    'Active quotes' => "SELECT COUNT(*) FROM quotes WHERE status = 'draft'",
    'Quotes with JOIN' => "SELECT COUNT(*) FROM quotes q LEFT JOIN clients c ON q.client_id = c.id"
];

foreach ($test_queries as $description => $query) {
    $query_start = microtime(true);
    try {
        $result = dbFetch($query);
        $query_end = microtime(true);
        $query_time = round(($query_end - $query_start) * 1000, 2);
        echo "   {$description}: {$query_time}ms\n";
    } catch (Exception $e) {
        echo "   {$description}: Error - " . $e->getMessage() . "\n";
    }
}
echo "\n";

echo "6. Creating maintenance script...\n";

// Create a simple maintenance script for regular optimization
$maintenance_sql = "-- Database Maintenance Script
-- Run this periodically to maintain optimal performance

-- Analyze database statistics
ANALYZE;

-- Vacuum database to reclaim space
VACUUM;

-- Rebuild indexes
REINDEX;

-- Check for fragmented space
PRAGMA integrity_check;
";

file_put_contents('database_maintenance.sql', $maintenance_sql);
echo "   ✓ Created database_maintenance.sql\n\n";

$end_time = microtime(true);
$total_time = round(($end_time - $start_time) * 1000, 2);

echo "=== Database Optimization Complete ===\n";
echo "Created {$created_indexes} new indexes\n";
echo "Total execution time: {$total_time}ms\n\n";

echo "Recommendations:\n";
echo "1. Run database_maintenance.sql periodically (weekly/monthly)\n";
echo "2. Monitor query performance regularly\n";
echo "3. Consider database backup before major optimizations\n";
echo "4. Test application performance after optimization\n\n";

echo "Next steps:\n";
echo "1. Run performance_test.php to compare before/after results\n";
echo "2. Implement caching layer for frequently accessed data\n";
echo "3. Consider query optimization for complex reports\n\n";
?>