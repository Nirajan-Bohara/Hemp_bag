<?php
class Database {
    private $host = "localhost";
    private $db_name = "Project";   // Your database name
    private $username = "root";     // Your MySQL username
    private $password = "";         // Your MySQL password
    private $port = 3309;           // Your MySQL port
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // Include port in the DSN string
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name}";

            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Optional: Log success for debugging
            error_log("Database connection successful to {$this->db_name} on port {$this->port}");
        } catch (PDOException $e) {
            // Log error and throw exception
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection failed: " . $e->getMessage());
        }

        return $this->conn;
    }
}
?>
