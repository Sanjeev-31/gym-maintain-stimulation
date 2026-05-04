<?php
session_start();
require "db.php"; 
$loginError = "";
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']); 
    $validPassword = "gym123"; 
    if($password === $validPassword && $username !== ""){
        $_SESSION['user'] = $username;
        $stmt = $pdo->prepare("SELECT * FROM user_data WHERE username=?");
        $stmt->execute([$username]);
        if(!$stmt->fetch()){
            $stmt = $pdo->prepare("INSERT INTO user_data (username) VALUES (?)");
            $stmt->execute([$username]);
        }
        header("Location: index.php");
        exit();
    } else {
        $loginError = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - FitZone Gym</title>
<style>
body { font-family:Arial; background:#111; color:white;
display:flex; justify-content:center; align-items:center; height:100vh; }
form { background:#1c1c1c; padding:30px; border-radius:10px; text-align:center; }
input { padding:10px; margin:10px; width:200px; }
button { padding:10px; background:#00ffcc; border:none; font-weight:bold; cursor:pointer; }
</style>
</head>
<body>
<form method="POST">
<h2>FitZone Gym Login</h2>
<?php if($loginError) echo "<p style='color:red;'>$loginError</p>"; ?>
<input type="text" name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit" name="login">Login</button>
</form>
</body>
</html>