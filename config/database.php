<?php
// config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "saba_massage_center";
    private $username = "root";
    private $password = "";
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            // سجل رسالة الخطأ بدلاً من عرضها للمستخدم
            error_log("Database connection error: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
?>
