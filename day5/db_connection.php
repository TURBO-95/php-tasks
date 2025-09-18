<?php
class Db {
    private static $instance = null;
    private $connection;

    private function __construct($host, $user, $password, $database) {
        try {
            $this->connection = new PDO(
                "mysql:host=$host;dbname=$database", 
                $user, 
                $password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            // Disable ONLY_FULL_GROUP_BY mode
            $this->connection->exec("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance($host = null, $user = null, $password = null, $database = null) {
        if (self::$instance === null) {
            if (!$host || !$user || !$password || !$database) {
                throw new Exception("Database credentials must be provided on first call");
            }
            self::$instance = new Db($host, $user, $password, $database);
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    // Get one record
    public function fetchOne($table, $columns = "*", $condition = "", $params = []) {
        $sql = "SELECT $columns FROM $table";
        if ($condition) $sql .= " WHERE $condition";
        $sql .= " LIMIT 1";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get multiple records
    public function fetchAll($table, $columns = "*", $condition = "", $params = [], $groupBy = "") {
        $sql = "SELECT $columns FROM $table";
        if ($condition) $sql .= " WHERE $condition";
        if ($groupBy) $sql .= " GROUP BY $groupBy";
    
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Insert record
    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($data);
        return $this->connection->lastInsertId();
    }

    // Update records
    public function update($table, $data, $condition, $conditionParams = []) {
        $setParts = [];
        $params = [];
    
        // Prepare SET part with named parameters
        foreach ($data as $key => $value) {
            $paramName = 'set_' . $key;
            $setParts[] = "$key = :$paramName";
            $params[$paramName] = $value;
        }
    
        // Prepare WHERE part with named parameters
        $whereParams = [];
        foreach ($conditionParams as $key => $value) {
            $paramName = 'where_' . $key;
            $condition = str_replace(':' . $key, ':' . $paramName, $condition);
            $whereParams[$paramName] = $value;
        }
    
        $sql = "UPDATE $table SET " . implode(', ', $setParts) . " WHERE $condition";
        $allParams = array_merge($params, $whereParams);
    
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($allParams);
        return $stmt->rowCount();
    }

    // Delete records
    public function delete($table, $condition, $params = []) {
        $sql = "DELETE FROM $table WHERE $condition";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    // Count records
    public function count($table, $condition = "", $params = []) {
        $sql = "SELECT COUNT(*) as count FROM $table";
        if ($condition) $sql .= " WHERE $condition";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // Custom query (for complex cases)
    public function query($sql, $params = []) {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}

// Initialize with your database credentials
$db = Db::getInstance("localhost", "root", "root", "test-php");
$conn = $db->getConnection();
?>