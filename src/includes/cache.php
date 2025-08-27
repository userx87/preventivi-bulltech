<?php
/**
 * Simple File-Based Cache System for MSP Preventivi
 */

class Cache {
    private $cacheDir;
    private $defaultTTL = 300; // 5 minutes default

    public function __construct($cacheDir = null) {
        $this->cacheDir = $cacheDir ?: __DIR__ . '/../../cache';
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    /**
     * Get cached data
     */
    public function get($key) {
        $file = $this->getCacheFile($key);

        if (!file_exists($file)) {
            return false;
        }

        $data = unserialize(file_get_contents($file));

        if ($data['expires'] < time()) {
            $this->delete($key);
            return false;
        }

        return $data['value'];
    }

    /**
     * Set cached data
     */
    public function set($key, $value, $ttl = null) {
        $ttl = $ttl ?: $this->defaultTTL;
        $data = [
            'value' => $value,
            'expires' => time() + $ttl
        ];

        $file = $this->getCacheFile($key);
        return file_put_contents($file, serialize($data)) !== false;
    }

    /**
     * Delete cached data
     */
    public function delete($key) {
        $file = $this->getCacheFile($key);
        if (file_exists($file)) {
            return unlink($file);
        }
        return false;
    }

    /**
     * Clear all cache
     */
    public function clear() {
        $files = glob($this->cacheDir . '/*.cache');
        foreach ($files as $file) {
            unlink($file);
        }
        return true;
    }

    /**
     * Get cache file path
     */
    private function getCacheFile($key) {
        return $this->cacheDir . '/' . md5($key) . '.cache';
    }
}

// Global cache instance
$cache = new Cache();

// Helper functions for common queries
function getCachedQuery($query, $key, $ttl = 300) {
    global $cache;

    $cached = $cache->get($key);
    if ($cached !== false) {
        return $cached;
    }

    $result = dbFetchAll($query);
    $cache->set($key, $result, $ttl);
    return $result;
}

function getCachedSingle($query, $key, $params = [], $ttl = 300) {
    global $cache;

    $cached = $cache->get($key);
    if ($cached !== false) {
        return $cached;
    }

    $result = dbFetch($query, $params);
    $cache->set($key, $result, $ttl);
    return $result;
}

// Specific cache functions for dashboard
function getCachedDashboardStats() {
    return getCachedQuery(
        "SELECT
            (SELECT COUNT(*) FROM clients) as total_clients,
            (SELECT COUNT(*) FROM quotes) as total_quotes,
            (SELECT SUM(total_monthly) FROM quotes WHERE status = 'accepted') as monthly_revenue",
        'dashboard_stats',
        180 // 3 minutes
    );
}

function getCachedRecentClients() {
    return getCachedQuery(
        "SELECT id, company_name, contact_person, email, created_at
         FROM clients ORDER BY created_at DESC LIMIT 10",
        'recent_clients',
        300 // 5 minutes
    );
}

function getCachedRecentQuotes() {
    return getCachedQuery(
        "SELECT q.id, q.quote_number, q.total_monthly, q.status, q.created_at, c.company_name
         FROM quotes q LEFT JOIN clients c ON q.client_id = c.id
         ORDER BY q.created_at DESC LIMIT 10",
        'recent_quotes',
        300 // 5 minutes
    );
}

// Clear cache on data changes
function clearCacheOnUpdate($pattern = '*') {
    global $cache;
    // For now, clear all cache when data is updated
    // In production, you might want to be more specific
    $cache->clear();
}
?>