<?php
session_start();
$_SESSION = [];
session_destroy();
if (isset($_COOKIE['session_id'])) {
    setcookie("session_id", "", time() - 3600, "/");
}
$user = isset($user) ? $user : "Guest"; 
echo '<script>
    alert("Session is deactive! Welcome ' . htmlspecialchars($user, ENT_QUOTES, 'UTF-8') . '!");
    window.location.href = "login.php";
</script>';
exit();
?>