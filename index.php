<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_festivals (days, city_id) VALUES (?, ?)');
    $stmt->execute([$_POST['days'], $_POST['city_id']]);
    header('Location: index.php');
    exit;
}

$festival = $pdo->query('SELECT * FROM exam_festivals')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Festivals</h1>

    <form method="post">
        festival name: <input type="text" name="festival_name" required>
        days: <input type="number" name="days" required>
        city id: <input type="number" name="city_id" required>
        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php  ?>
            <div class="card">
                <p>ID: <?= (int) $city_id['city_id'] ?></p>
                <p>days: <?= htmlspecialchars($festival['days'] ?? '') ?></p>
                <p>city_id: <?= htmlspecialchars($festival['city_id'] ?? '') ?></p>
                
            </div>
        <?php  ?>
    </div>
</body>
</html>



