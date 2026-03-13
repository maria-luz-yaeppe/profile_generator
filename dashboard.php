<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="card">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['user']); ?>!</h2>
        <p>You are successfully logged in.</p>
        <hr>
        <div style="margin-top: 20px;">
            <a href="profile.php">View Profile</a> | <a href="logout.php">Logout</a>
        </div>
    </div>
    <footer>
        <p><a href="https://www.facebook.com/maria.luz.subrado.2024?" target="_blank">Facebook</a> - developed by: Mr.Zeddley</p>
    </footer>
</body>
</html>