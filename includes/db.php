<?php
// db.php — Database connection wrapper using PDO

// Securely locate and include configuration
$config_path = dirname(__DIR__) . '/config/config.php';
if (file_exists($config_path)) {
    require_once $config_path;
}

/**
 * Connects to the database and returns a PDO instance.
 * Returns null if the database is not configured or fails to connect.
 *
 * @return PDO|null
 */
function get_db_connection() {
    static $db = null;
    
    // Return existing connection if already initialized
    if ($db !== null) {
        return $db;
    }

    // Ensure constants are defined before attempting connection
    if (!defined('DB_HOST') || !defined('DB_NAME') || !defined('DB_USER') || !defined('DB_PASS')) {
        return null;
    }

    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $db = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $db;
    } catch (PDOException $e) {
        // Return null silently. Pages will fall back to static arrays gracefully.
        return null;
    }
}
?>
