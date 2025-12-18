<?php
include_once '../src/Database.php';
include_once '../src/Subscriber.php';

$database = new Database();
$db = $database->getConnection();
$subscriber = new Subscriber($db);

// Отримуємо ID з адреси посилання (?id=1)
$id = isset($_GET['id']) ? $_GET['id'] : die('ПОМИЛКА: ID не знайдено.');

// Якщо форму відправлено (натиснули "Оновити")
if ($_POST) {
    if ($subscriber->update($id, $_POST['first_name'], $_POST['last_name'], $_POST['passport'], $_POST['phone'])) {
        header("Location: index.php");
        exit;
    } else {
        echo "Помилка оновлення.";
    }
}

// Завантажуємо поточні дані абонента, щоб показати їх у формі
$row = $subscriber->readOne($id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Редагування</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 500px; margin: 0 auto; }
        input { width: 100%; padding: 10px; margin: 5px 0 20px 0; display: block; }
        .btn { background: #FFA500; color: white; padding: 10px 20px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Редагування абонента #<?php echo $id; ?></h1>
    
    <form action="edit.php?id=<?php echo $id; ?>" method="post">
        <label>Ім'я</label>
        <input type="text" name="first_name" value="<?php echo $row['first_name']; ?>" required>

        <label>Прізвище</label>
        <input type="text" name="last_name" value="<?php echo $row['last_name']; ?>" required>

        <label>Паспорт</label>
        <input type="text" name="passport" value="<?php echo $row['passport_data']; ?>" required>

        <label>Телефон</label>
        <input type="text" name="phone" value="<?php echo $row['contact_phone']; ?>" required>

        <a href="index.php">Скасувати</a>
        <button type="submit" class="btn">Оновити</button>
    </form>
</body>
</html>