<?php
include_once '../src/Database.php';
include_once '../src/Subscriber.php';

// Отримуємо ID
$id = isset($_GET['id']) ? $_GET['id'] : die('ПОМИЛКА: ID не вказано.');

$database = new Database();
$db = $database->getConnection();
$subscriber = new Subscriber($db);

// Видаляємо
if ($subscriber->delete($id)) {
    // Повертаємося на головну
    header("Location: index.php");
} else {
    echo "Не вдалося видалити запис.";
}
?>