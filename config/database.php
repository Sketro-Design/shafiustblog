<?php
// Database Configuration for Hostinger
// Update these values with your Hostinger database credentials

// Database credentials - CHANGE THESE FOR PRODUCTION
define('DB_HOST', 'localhost');
define('DB_NAME', 'shafiustblog');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Create PDO connection
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

// Helper function to execute query
function dbQuery($sql, $params = []) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Database query error: " . $e->getMessage());
        return false;
    }
}

// Helper function to fetch single row
function dbFetchOne($sql, $params = []) {
    $stmt = dbQuery($sql, $params);
    return $stmt ? $stmt->fetch() : false;
}

// Helper function to fetch all rows
function dbFetchAll($sql, $params = []) {
    $stmt = dbQuery($sql, $params);
    return $stmt ? $stmt->fetchAll() : false;
}

// Helper function to get last insert ID
function dbLastInsertId() {
    $pdo = getDBConnection();
    return $pdo->lastInsertId();
}

// Helper function to count rows
function dbCount($table, $where = '', $params = []) {
    $sql = "SELECT COUNT(*) as count FROM `$table`";
    if (!empty($where)) {
        $sql .= " WHERE $where";
    }
    $result = dbFetchOne($sql, $params);
    return $result ? $result['count'] : 0;
}
