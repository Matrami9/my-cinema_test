
<?php
class Database {
    private $host = "localhost";
    private $db_name = "my_cinema";
    private $username = "cinema_user";
    private $password = "password123";
    public $conn;

    public function getConnection() {
    $this->conn = null;
    try {
        $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $exception) {
        die("Erreur de connexion : " . $exception->getMessage());
    }

    return $this->conn; 
    }
}