<?php
// config/database.php

class Database {
    private $host = 'localhost';
    private $db_name = 'bcagro';
    private $username = 'root';
    private $password = '1234';
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }

        return $this->conn;
    }
}

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Helper function to execute queries with error handling
function executeQuery($db, $sql, $params = []) {
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch(PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        return false;
    }
}

// Helper function to get single record
function getSingleRecord($db, $sql, $params = []) {
    $stmt = executeQuery($db, $sql, $params);
    return $stmt ? $stmt->fetch() : false;
}

// Helper function to get multiple records
function getMultipleRecords($db, $sql, $params = []) {
    $stmt = executeQuery($db, $sql, $params);
    return $stmt ? $stmt->fetchAll() : [];
}

// Helper function to insert record and return ID
function insertRecord($db, $sql, $params = []) {
    if (executeQuery($db, $sql, $params)) {
        return $db->lastInsertId();
    }
    return false;
}

?>