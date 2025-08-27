<?php
/**
 * Dashboard Controller for MSP Preventivi
 */

require_once 'src/includes/cache.php';

class DashboardController {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function index() {
        requireLogin();

        // Get dashboard statistics with caching
        $stats = $this->getDashboardStats();
        $recent_quotes = $this->getRecentQuotes();
        $recent_clients = $this->getRecentClients();

        include 'src/views/dashboard/index.php';
    }

    private function getDashboardStats() {
        // Use cached dashboard stats
        $cached_stats = getCachedDashboardStats();

        if (!empty($cached_stats)) {
            $stats = $cached_stats[0]; // First row contains the aggregated data
        } else {
            // Fallback if cache fails
            $stats = [];
            $stats['total_clients'] = dbFetch("SELECT COUNT(*) as count FROM clients")['count'];
            $stats['total_quotes'] = dbFetch("SELECT COUNT(*) as count FROM quotes")['count'];
            $stats['monthly_revenue'] = 0;
        }

        // Get quotes by status (this is less frequent, cache for 5 minutes)
        $status_stats = getCachedQuery(
            "SELECT status, COUNT(*) as count FROM quotes GROUP BY status",
            'quotes_by_status',
            300
        );

        $stats['quotes_by_status'] = [];
        foreach ($status_stats as $stat) {
            $stats['quotes_by_status'][$stat['status']] = $stat['count'];
        }

        return $stats;
    }

    private function getRecentQuotes() {
        return getCachedRecentQuotes();
    }

    private function getRecentClients() {
        return getCachedRecentClients();
    }
}
?>