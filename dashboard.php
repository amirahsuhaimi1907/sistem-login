<?php
session_start();

// Semak jika pengguna sudah log masuk
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard</title>
    </head>
    <body>
        <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>Anda telah berjaya log masuk ke dalam sistem.</p>
        <a href="logout.php">Log Keluar</a>
    </body>
</html>
