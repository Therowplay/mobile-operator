<?php
include_once '../src/Database.php';
include_once '../src/Subscriber.php';

$id = isset($_GET['id']) ? $_GET['id'] : die('ПОМИЛКА: ID не вказано.');

$database = new Database();
$db = $database->getConnection();
$subscriber = new Subscriber($db);

// Отримуємо дані абонента, щоб показати, кого саме ми видаляємо
$row = $subscriber->readOne($id);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Підтвердження видалення</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .box { border: 1px solid #ccc; padding: 20px; display: inline-block; border-radius: 10px; background: #f9f9f9; }
        .btn-yes { background: #ff4444; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 10px; }
        .btn-no { background: #ccc; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Увага!</h2>
    <p>Ви дійсно хочете видалити абонента:</p>
    <h3><?php echo $row['first_name'] . " " . $row['last_name']; ?>?</h3>
    <p>Цю дію неможливо скасувати.</p>

    <br>
    
    <a href="index.php" class="btn-no">Скасувати</a>

    <a href="delete.php?id=<?php echo $id; ?>" class="btn-yes">Так, видалити</a>
</div>

</body>
</html>