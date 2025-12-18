<?php
class Database {
    // Оголошуємо змінні
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function getConnection() {
        $this->conn = null;

        // Отримуємо параметри з змінних середовища (які приходять з .env)
        $this->host = getenv('DB_HOST') ?: 'mysql';
        $this->db_name = getenv('MYSQL_DATABASE') ?: 'mobile_operator_db';
        $this->username = getenv('MYSQL_USER') ?: 'app';
        $this->password = getenv('MYSQL_PASSWORD') ?: 'secret';

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Налаштування режиму помилок та формату даних
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch(PDOException $exception) {
            echo "Помилка підключення: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>