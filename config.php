<?php
// Database configuration - Auto-detect MySQL/SQLite
define('DB_HOST', 'localhost:8889'); // MAMP MySQL default port
define('DB_USER', 'root');
define('DB_PASS', 'root'); // MAMP default password
define('DB_NAME', 'prac13_secure_auth1');
define('SQLITE_DB_PATH', __DIR__ . '/database/secure_auth.db');

// Create database connection with fallback to SQLite
function getDBConnection() {
    // Try MySQL first (MAMP)
    try {
        $pdo = new PDO("mysql:host=localhost;port=8889;dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        // Fallback to SQLite if MySQL is not available
        try {
            // Create database directory if it doesn't exist
            $dbDir = dirname(SQLITE_DB_PATH);
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0755, true);
            }
            
            $pdo = new PDO("sqlite:" . SQLITE_DB_PATH);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        } catch(PDOException $e2) {
            die("Database connection failed (both MySQL and SQLite): " . $e2->getMessage());
        }
    }
}

// Initialize database and create tables if they don't exist
function initializeDatabase() {
    try {
        // Try MySQL first (MAMP)
        try {
            // First connect without specifying database
            $pdo = new PDO("mysql:host=localhost;port=8889;charset=utf8mb4", DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database if it doesn't exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            // Now connect to the specific database
            $pdo = getDBConnection();
            
            // Create users table - MySQL syntax
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                last_login TIMESTAMP NULL,
                last_seen TIMESTAMP NULL,
                login_attempts INT DEFAULT 0,
                account_locked BOOLEAN DEFAULT FALSE,
                locked_until TIMESTAMP NULL
            )";
            
            $pdo->exec($sql);
            return $pdo;
            
        } catch(PDOException $e) {
            // Fallback to SQLite
            $pdo = getDBConnection(); // This will automatically use SQLite fallback
            
            // Create users table - SQLite syntax
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password_hash TEXT NOT NULL,
                full_name TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                last_login DATETIME,
                last_seen DATETIME,
                login_attempts INTEGER DEFAULT 0,
                account_locked INTEGER DEFAULT 0,
                locked_until DATETIME
            )";
            
            $pdo->exec($sql);
            return $pdo;
        }
        
    } catch(PDOException $e) {
        die("Database initialization failed: " . $e->getMessage());
    }
}

// Helper function to detect database type
function getDatabaseType() {
    try {
        $pdo = getDBConnection();
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        return $driver; // Returns 'mysql' or 'sqlite'
    } catch(Exception $e) {
        return 'unknown';
    }
}

// Security functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePassword($password) {
    // At least 8 characters, 1 uppercase, 1 lowercase, 1 number, 1 special character
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// CSRF Protection
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function generateCSRFToken() {
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generate a secure random password for password reset
 */
function generateSecurePassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    return substr(str_shuffle($chars), 0, $length);
}

/**
 * Log security events for monitoring
 */
function logSecurityEvent($event, $details = '') {
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    $logEntry = "[{$timestamp}] {$event} - IP: {$ip} - Details: {$details} - User Agent: {$userAgent}" . PHP_EOL;
    
    // Log to file (create logs directory if it doesn't exist)
    if (!is_dir('logs')) {
        mkdir('logs', 0755, true);
    }
    
    file_put_contents('logs/security.log', $logEntry, FILE_APPEND | LOCK_EX);
}
?>