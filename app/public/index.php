<?php
// Підключаємо класи
include_once '../src/Database.php';
include_once '../src/Subscriber.php';

// З'єднуємося з базою
$database = new Database();
$db = $database->getConnection();

// Створюємо об'єкт Абонента і читаємо дані
$subscriber = new Subscriber($db);
$stmt = $subscriber->read();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Мобільний оператор - Абоненти</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h1>Список абонентів</h1>
    
    <a href="create.php" style="background: #008CBA; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">+ Додати абонента</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Ім'я</th>
            <th>Прізвище</th>
            <th>Паспорт</th>
            <th>Телефон</th>
            <th>Дії</th> </tr>

        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?php echo $row['subscriber_id']; ?></td>
            <td><?php echo $row['first_name']; ?></td>
            <td><?php echo $row['last_name']; ?></td>
            <td><?php echo $row['passport_data']; ?></td>
            <td><?php echo $row['contact_phone']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['subscriber_id']; ?>" style="color: blue;">Редагувати</a>
                <a href="confirm_delete.php?id=<?php echo $row['subscriber_id']; ?>" 
                style="color: red; text-decoration: none;">Видалити</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>