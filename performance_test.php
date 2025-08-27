<?php
/**
 * Performance Test Script for MSP Preventivi
 * Tests database queries and application performance
 */

require_once 'config/config.php';
require_once 'src/includes/database.php';
require_once 'src/includes/functions.php';

// Start timing
$start_time = microtime(true);

echo "=== MSP Preventivi - Performance Test ===\n";
echo "Starting performance analysis...\n\n";

// Test 1: Database Connection Time
echo "1. Database Connection Test:\n";
$db_start = microtime(true);
$db = getDB();
$db_end = microtime(true);
$db_connection_time = round(($db_end - $db_start) * 1000, 2);
echo "   Connection time: {$db_connection_time}ms\n\n";

// Test 2: Simple SELECT queries
echo "2. Simple Query Performance:\n";

$queries = [
    'count_clients' => "SELECT COUNT(*) as count FROM clients",
    'count_quotes' => "SELECT COUNT(*) as count FROM quotes",
    'count_users' => "SELECT COUNT(*) as count FROM users",
    'recent_clients' => "SELECT id, company_name FROM clients ORDER BY created_at DESC LIMIT 10",
    'recent_quotes' => "SELECT id, quote_number FROM quotes ORDER BY created_at DESC LIMIT 10"
];

foreach ($queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $count = is_array($result) ? count($result) : 0;
    echo "   {$name}: {$query_time}ms (rows: {$count})\n";
}
echo "\n";

// Test 3: Complex JOIN queries
echo "3. Complex JOIN Query Performance:\n";

$complex_queries = [
    'quotes_with_clients' => "
        SELECT q.id, q.quote_number, q.total_monthly, q.status, c.company_name
        FROM quotes q
        LEFT JOIN clients c ON q.client_id = c.id
        ORDER BY q.created_at DESC
        LIMIT 50
    ",
    'dashboard_stats' => "
        SELECT
            (SELECT COUNT(*) FROM clients) as total_clients,
            (SELECT COUNT(*) FROM quotes) as total_quotes,
            (SELECT SUM(total_monthly) FROM quotes WHERE status = 'accepted') as monthly_revenue
    ",
    'quote_details' => "
        SELECT q.*, c.company_name, c.contact_person, c.email,
               dt.name as device_name, dt.display_name as device_display,
               s.name as service_name, s.display_name as service_display,
               hp.hours, hp.discount_percentage
        FROM quotes q
        LEFT JOIN clients c ON q.client_id = c.id
        LEFT JOIN quote_devices qd ON q.id = qd.quote_id
        LEFT JOIN device_types dt ON qd.device_type_id = dt.id
        LEFT JOIN quote_services qs ON q.id = qs.quote_id
        LEFT JOIN additional_services s ON qs.service_id = s.id
        LEFT JOIN quote_hour_packages qh ON q.id = qh.quote_id
        LEFT JOIN hour_packages hp ON qh.hour_package_id = hp.id
        LIMIT 20
    "
];

foreach ($complex_queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $count = is_array($result) ? count($result) : 0;
    echo "   {$name}: {$query_time}ms (rows: {$count})\n";
}
echo "\n";

// Test 4: Pagination queries (simulating real-world usage)
echo "4. Pagination Query Performance:\n";

$pagination_queries = [
    'clients_page_1' => "SELECT * FROM clients ORDER BY created_at DESC LIMIT 10 OFFSET 0",
    'clients_page_2' => "SELECT * FROM clients ORDER BY created_at DESC LIMIT 10 OFFSET 10",
    'quotes_page_1' => "SELECT q.*, c.company_name FROM quotes q LEFT JOIN clients c ON q.client_id = c.id ORDER BY q.created_at DESC LIMIT 10 OFFSET 0",
    'quotes_page_2' => "SELECT q.*, c.company_name FROM quotes q LEFT JOIN clients c ON q.client_id = c.id ORDER BY q.created_at DESC LIMIT 10 OFFSET 10"
];

foreach ($pagination_queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $count = is_array($result) ? count($result) : 0;
    echo "   {$name}: {$query_time}ms (rows: {$count})\n";
}
echo "\n";

// Test 5: Search queries
echo "5. Search Query Performance:\n";

$search_queries = [
    'search_clients' => "SELECT * FROM clients WHERE company_name LIKE ? OR contact_person LIKE ? LIMIT 10",
    'search_quotes' => "SELECT q.*, c.company_name FROM quotes q LEFT JOIN clients c ON q.client_id = c.id WHERE q.quote_number LIKE ? OR c.company_name LIKE ? LIMIT 10"
];

foreach ($search_queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query, ['%test%', '%test%']);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $count = is_array($result) ? count($result) : 0;
    echo "   {$name}: {$query_time}ms (rows: {$count})\n";
}
echo "\n";

// Test 6: Memory usage
echo "6. Memory Usage:\n";
$memory_usage = memory_get_peak_usage(true);
$memory_mb = round($memory_usage / 1024 / 1024, 2);
echo "   Peak memory usage: {$memory_mb}MB\n\n";

// Log detailed query times for analysis
echo "=== Detailed Performance Logs ===\n";
$query_times = [];

// Collect all query times
foreach ($queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $query_times[$name] = $query_time;
    echo "LOG: {$name} query took {$query_time}ms\n";
}

foreach ($complex_queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $query_times[$name] = $query_time;
    echo "LOG: {$name} query took {$query_time}ms\n";
}

foreach ($pagination_queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $query_times[$name] = $query_time;
    echo "LOG: {$name} query took {$query_time}ms\n";
}

foreach ($search_queries as $name => $query) {
    $query_start = microtime(true);
    $result = dbFetchAll($query, ['%test%', '%test%']);
    $query_end = microtime(true);
    $query_time = round(($query_end - $query_start) * 1000, 2);
    $query_times[$name] = $query_time;
    echo "LOG: {$name} query took {$query_time}ms\n";
}
echo "\n";

// Test 7: Database size and structure
echo "7. Database Analysis:\n";
$tables = dbFetchAll("SELECT name FROM sqlite_master WHERE type='table'");
echo "   Tables found: " . count($tables) . "\n";

foreach ($tables as $table) {
    $count = dbFetch("SELECT COUNT(*) as count FROM {$table['name']}")['count'];
    echo "   - {$table['name']}: {$count} records\n";
}
echo "\n";

// Test 8: Index analysis
echo "8. Index Analysis:\n";
$indexes = dbFetchAll("SELECT name, tbl_name, sql FROM sqlite_master WHERE type='index' AND name NOT LIKE 'sqlite_%'");
echo "   Total indexes: " . count($indexes) . "\n";

foreach ($indexes as $index) {
    echo "   - {$index['name']} on {$index['tbl_name']}\n";
}
echo "\n";

// Total execution time
$end_time = microtime(true);
$total_time = round(($end_time - $start_time) * 1000, 2);
echo "=== Performance Test Complete ===\n";
echo "Total execution time: {$total_time}ms\n";
echo "Database connection time: {$db_connection_time}ms\n";
echo "Peak memory usage: {$memory_mb}MB\n\n";

// Performance recommendations
echo "=== Recommendations ===\n";
echo "1. Database Performance:\n";
echo "   - Consider adding indexes for frequently searched columns\n";
echo "   - Review complex JOIN queries for optimization\n";
echo "   - Implement query result caching\n\n";

echo "2. Application Performance:\n";
echo "   - Implement output caching for static content\n";
echo "   - Consider pagination optimization\n";
echo "   - Review memory usage patterns\n\n";

echo "3. Monitoring:\n";
echo "   - Set up query performance monitoring\n";
echo "   - Monitor database growth\n";
echo "   - Track response times\n\n";
?>