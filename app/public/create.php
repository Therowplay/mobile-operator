<?php
include_once '../src/Database.php';
include_once '../src/Subscriber.php';

$database = new Database();
$db = $database->getConnection();
$subscriber = new Subscriber($db);

// Якщо форму відправлено (натиснули кнопку "Зберегти")
if ($_POST) {
    // Викликаємо метод create
    if ($subscriber->create($_POST['first_name'], $_POST['last_name'], $_POST['passport'], $_POST['phone'])) {
        // Якщо успішно — перенаправляємо на головну
        header("Location: index.php");
        exit;
    } else {
        echo "<div style='color:red;'>Помилка при створенні!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати абонента</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 500px; margin: 0 auto; }
        input { width: 100%; padding: 10px; margin: 5px 0 20px 0; display: block; }
        label { font-weight: bold; }
        .btn { background: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .back { text-decoration: none; color: #333; margin-right: 15px; }
    </style>
</head>
<body>
    <h1>Новий абонент</h1>
    <form action="create.php" method="post">
        <label>Ім'я</label>
        <input type="text" name="first_name" required>

        <label>Прізвище</label>
        <input type="text" name="last_name" required>

        <label>Паспорт (Серія/Номер)</label>
        <input type="text" name="passport" required>

        <label>Контактний телефон</label>
        <input type="text" name="phone" value="+380" required>

        <a href="index.php" class="back">Скасувати</a>
        <button type="submit" class="btn">Зберегти</button>
    </form>
</body>
</html>