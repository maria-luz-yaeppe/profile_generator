<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title> Features</title>
</head>
<body>
    <div class="card">
        <h2>Facebook Page</h2>
        <p>Visit my Facebook profile by clicking the link below:</p>
                <p>FOLLOW MY FACEBOOK ACCOUNT!</p>
                 


        <ul style="text-align: left;">
            <li><a href="https://www.facebook.com/maria.luz.subrado.2024?" target="_blank">Maria is on Facebook</a></li>
        </ul>
        <div style="margin-top: 20px;">
            <a href="dashboard.php">← Back to Dashboard</a>
        </div>
    </div>
    <footer>
        <p><a href="https://www.facebook.com/maria.luz.subrado.2024?" target="_blank">Facebook</a> Developed by Mr.Zeddley</p>
    </footer>
</body>
</html>