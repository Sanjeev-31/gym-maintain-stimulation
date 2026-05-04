<?php
session_start();
require "db.php";
if (!isset($_SESSION['user'])) {
    echo "Access denied.";
    exit();
}
if ($_SESSION['user'] === 'admin') {
    $stmt = $pdo->query("SELECT * FROM user_data ORDER BY created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM user_data WHERE username = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user']]);
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Gym-Goers</title>
<style>
body { font-family: Arial; background:#111; color:white; padding:20px; }
h1 { color:#00ffcc; }
table { width:100%; border-collapse: collapse; margin-top:20px; }
th, td { padding:10px; text-align:left; border-bottom:1px solid #333; }
th { background:#000; color:#00ffcc; }
tr:hover { background:#222; }
</style>
</head>
<body>
<h1>All Gym-Goers</h1>
<table>
    <tr>
        <th>Username</th>
        <th>BMI</th>
        <th>BMI Result</th>
        <th>Daily Calories</th>
        <th>Trainer Day</th>
        <th>Trainer Name</th>
        <th>Joined On</th>
        <th>Last Updated</th>
    </tr>
    <?php foreach($users as $user): ?>
    <tr>
        <td><?php echo htmlspecialchars($user['username']); ?></td>
        <td><?php echo $user['bmi'] ?? "-"; ?></td>
        <td><?php echo $user['bmi_result'] ?? "-"; ?></td>
        <td><?php echo $user['daily_calories'] ?? "-"; ?></td>
        <td><?php echo $user['trainer_day'] ?? "-"; ?></td>
        <td><?php echo $user['trainer_name'] ?? "-"; ?></td>
        <td><?php echo $user['created_at']; ?></td>
        <td><?php echo $user['updated_at']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<br>
<a href="index.php" style="color:#00ffcc;">&larr; Back to Dashboard</a>
</body>
</html>