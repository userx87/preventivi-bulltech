<?php
/**
 * Database connection and utilities for MSP Preventivi
 */

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $this->pdo = new PDO(DB_DSN);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Enable foreign keys for SQLite
            $this->pdo->exec('PRAGMA foreign_keys = ON');

            // Create database and tables if they don't exist
            $this->initializeDatabase();

        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    private function initializeDatabase() {
        $schemaPath = __DIR__ . '/../../database/schema.sql';
        $initPath = __DIR__ . '/../../database/init.sql';

        // Check if tables already exist
        $result = $this->pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
        $tablesExist = $result->fetch();

        if (!$tablesExist && file_exists($schemaPath)) {
            // Create tables only if they don't exist
            $schema = file_get_contents($schemaPath);
            $this->pdo->exec($schema);
        }

        if (!$tablesExist && file_exists($initPath)) {
            // Insert initial data only if tables were just created
            $init = file_get_contents($initPath);
            $this->pdo->exec($init);
        }
    }

    // Generic query method
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Get single row
    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }

    // Get multiple rows
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    // Insert and return last insert ID
    public function insert($sql, $params = []) {
        $this->query($sql, $params);
        return $this->pdo->lastInsertId();
    }

    // Begin transaction
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }

    // Commit transaction
    public function commit() {
        return $this->pdo->commit();
    }

    // Rollback transaction
    public function rollback() {
        return $this->pdo->rollback();
    }
}

// Get database instance
function getDB() {
    return Database::getInstance()->getConnection();
}

// Database utility functions
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    // Check for null or empty data values
    if (is_null($data) || empty($data)) {
        return ''; // Return empty string for null/empty data
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function generateQuoteNumber() {
    $year = date('Y');
    $month = date('m');
    $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    return "MSP-{$year}{$month}-{$random}";
}

function formatCurrency($amount) {
     error_log("[DATABASE_DEBUG] formatCurrency called with: " . json_encode($amount) . " (type: " . gettype($amount) . ")");
     if (!is_numeric($amount) && $amount !== null) {
         error_log("[DATABASE_DEBUG] WARNING: formatCurrency received non-numeric value: " . json_encode($amount));
         $amount = 0;
     }
     return number_format($amount ?? 0, 2, ',', '.') . ' €';
}

function calculateAnnualPrice($monthly) {
    return $monthly * 12;
}

// PDO helper functions for easier use
function dbQuery($sql, $params = []) {
     // Convert any non-scalar parameters to strings to prevent "Array to string conversion" errors
     $cleanedParams = [];
     foreach ($params as $key => $param) {
         if (is_array($param)) {
             error_log("[DATABASE] WARNING: Array parameter at index $key converted to string: " . json_encode($param));
             $cleanedParams[$key] = json_encode($param); // Convert array to JSON string for logging
         } elseif (is_object($param)) {
             $cleanedParams[$key] = (string)$param;
         } else {
             $cleanedParams[$key] = $param;
         }
     }

     $db = getDB();
     $stmt = $db->prepare($sql);
     $stmt->execute($cleanedParams);
     return $stmt;
}

function dbFetch($sql, $params = []) {
    $stmt = dbQuery($sql, $params);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null; // Return null instead of false for consistency
}

function dbFetchAll($sql, $params = []) {
    return dbQuery($sql, $params)->fetchAll();
}

function dbInsert($sql, $params = []) {
    dbQuery($sql, $params);
    return getDB()->lastInsertId();
}
?>