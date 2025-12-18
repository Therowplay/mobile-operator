<?php

class Subscriber {
    private $conn;
    private $table_name = "subscribers";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Метод для отримання всіх абонентів (READ)
    public function read() {
        // Простий запит: вибрати все з таблиці абонентів
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY subscriber_id DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    // Метод для створення нового абонента (CREATE)
    public function create($first_name, $last_name, $passport_data, $phone) {
        // SQL-запит на вставку
        $query = "INSERT INTO " . $this->table_name . " 
                  (registered_by_agent_id, first_name, last_name, passport_data, contact_phone, registration_date) 
                  VALUES (1, :first_name, :last_name, :passport, :phone, NOW())";
                  // registered_by_agent_id = 1

        $stmt = $this->conn->prepare($query);

        // Очищення даних
        $first_name = htmlspecialchars(strip_tags($first_name));
        $last_name = htmlspecialchars(strip_tags($last_name));
        $passport_data = htmlspecialchars(strip_tags($passport_data));
        $phone = htmlspecialchars(strip_tags($phone));

        // Прив'язка параметрів
        $stmt->bindParam(":first_name", $first_name);
        $stmt->bindParam(":last_name", $last_name);
        $stmt->bindParam(":passport", $passport_data);
        $stmt->bindParam(":phone", $phone);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    // Метод для отримання одного абонента
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE subscriber_id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Метод для оновлення даних
    public function update($id, $first_name, $last_name, $passport_data, $phone) {
        $query = "UPDATE " . $this->table_name . " 
                  SET first_name = :first_name, 
                      last_name = :last_name, 
                      passport_data = :passport, 
                      contact_phone = :phone 
                  WHERE subscriber_id = :id";

        $stmt = $this->conn->prepare($query);

        // Очищення
        $first_name = htmlspecialchars(strip_tags($first_name));
        $last_name = htmlspecialchars(strip_tags($last_name));
        $passport_data = htmlspecialchars(strip_tags($passport_data));
        $phone = htmlspecialchars(strip_tags($phone));
        $id = htmlspecialchars(strip_tags($id));

        // Прив'язка
        $stmt->bindParam(":first_name", $first_name);
        $stmt->bindParam(":last_name", $last_name);
        $stmt->bindParam(":passport", $passport_data);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    // Метод для ВИДАЛЕННЯ (DELETE)
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE subscriber_id = :id";

        $stmt = $this->conn->prepare($query);

        // Очищення та прив'язка
        $id = htmlspecialchars(strip_tags($id));
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

?>