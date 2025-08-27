<?php
/**
 * Advanced Monitoring and Metrics for MSP Preventivi
 */

// Performance monitoring
function startPerformanceTimer($key) {
    global $performance_timers;
    $performance_timers[$key] = microtime(true);
}

function endPerformanceTimer($key) {
    global $performance_timers;
    if (isset($performance_timers[$key])) {
        $start_time = $performance_timers[$key];
        $end_time = microtime(true);
        $duration = ($end_time - $start_time) * 1000; // Convert to milliseconds

        logMetric("performance.$key", $duration, 'ms');
        return $duration;
    }
    return 0;
}

// System health check
function getSystemHealth() {
    $health = [
        'database' => checkDatabaseHealth(),
        'disk_space' => checkDiskSpace(),
        'memory_usage' => checkMemoryUsage(),
        'uptime' => getSystemUptime(),
        'timestamp' => date('c')
    ];

    return $health;
}

function checkDatabaseHealth() {
    try {
        $db = getDB();
        $db->query("SELECT 1")->fetch();
        return ['status' => 'healthy', 'response_time' => measureQueryTime("SELECT 1")];
    } catch (Exception $e) {
        logError("Database health check failed: " . $e->getMessage());
        return ['status' => 'unhealthy', 'error' => $e->getMessage()];
    }
}

function checkDiskSpace() {
    $free_space = disk_free_space(__DIR__ . '/../../');
    $total_space = disk_total_space(__DIR__ . '/../../');
    $used_percentage = (($total_space - $free_space) / $total_space) * 100;

    return [
        'free_gb' => round($free_space / 1024 / 1024 / 1024, 2),
        'total_gb' => round($total_space / 1024 / 1024 / 1024, 2),
        'used_percentage' => round($used_percentage, 2)
    ];
}

function checkMemoryUsage() {
    $memory_usage = memory_get_peak_usage(true);
    return [
        'peak_mb' => round($memory_usage / 1024 / 1024, 2),
        'limit_mb' => round(ini_get('memory_limit') * 1024 * 1024 / 1024 / 1024, 2)
    ];
}

function getSystemUptime() {
    if (function_exists('posix_uname')) {
        $uptime = shell_exec('uptime -p');
        return trim($uptime);
    }
    return 'Unknown';
}

// Query performance monitoring
function measureQueryTime($query, $params = []) {
    startPerformanceTimer('db_query');
    $db = getDB();
    $result = $db->query($query, $params)->fetch();
    $time = endPerformanceTimer('db_query');

    if ($time > 1000) { // Log slow queries (> 1 second)
        logMetric("slow_query", $time, 'ms', ['query' => substr($query, 0, 100) . '...']);
    }

    return $time;
}

// Log metrics
function logMetric($metric, $value, $unit = '', $tags = []) {
    $log_entry = sprintf(
        "[METRIC] %s %s %s %s\n",
        date('c'),
        $metric,
        $value,
        $unit
    );

    if (!empty($tags)) {
        $log_entry .= "TAGS: " . json_encode($tags) . "\n";
    }

    $log_file = __DIR__ . '/../../logs/metrics.log';
    ensureDirectoryExists(dirname($log_file));
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

// Error logging enhancement
function logError($message, $context = []) {
    $log_entry = sprintf(
        "[ERROR] %s %s %s\n",
        date('c'),
        $message,
        !empty($context) ? json_encode($context) : ''
    );

    $log_file = __DIR__ . '/../../logs/errors.log';
    ensureDirectoryExists(dirname($log_file));
    file_put_contents($log_file, $log_entry, FILE_APPEND);

    // Send to standard PHP error log as well
    error_log($message);
}

// User activity monitoring
function trackUserActivity($action, $details = []) {
    $activity = [
        'timestamp' => date('c'),
        'user_id' => $_SESSION['user_id'] ?? 'guest',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'action' => $action,
        'details' => $details,
        'session_id' => session_id()
    ];

    $log_entry = json_encode($activity) . "\n";
    $log_file = __DIR__ . '/../../logs/user_activity.log';
    ensureDirectoryExists(dirname($log_file));
    file_put_contents($log_file, $log_entry, FILE_APPEND);

    // Log as metric for monitoring
    logMetric("user_activity.$action", 1, 'count');
}

// Security monitoring
function logSecurityEvent($event, $severity = 'medium', $details = []) {
    $security_event = [
        'timestamp' => date('c'),
        'event' => $event,
        'severity' => $severity,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'user_id' => $_SESSION['user_id'] ?? 'guest',
        'details' => $details,
        'request_uri' => $_SERVER['REQUEST_URI'] ?? 'unknown',
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown'
    ];

    $log_entry = json_encode($security_event) . "\n";
    $log_file = __DIR__ . '/../../logs/security.log';
    ensureDirectoryExists(dirname($log_file));
    file_put_contents($log_file, $log_entry, FILE_APPEND);

    // Log as metric
    logMetric("security.$event", 1, 'count', ['severity' => $severity]);
}

// Initialize global timers array
if (!isset($GLOBALS['performance_timers'])) {
    $GLOBALS['performance_timers'] = [];
}

// Auto-start session monitoring
if (isset($_SESSION)) {
    trackUserActivity('session_active');
}
?>