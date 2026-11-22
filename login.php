<?php
session_start();
include 'config.php';

// Jika sudah log masuk, terus ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $sql = "SELECT id, username, password FROM users WHERE username = '$user'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        // Sahkan kata laluan
        if (password_verify($pass, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Kata laluan salah!";
        }
    } else {
        $error = "Nama pengguna tidak dijumpai!";
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Log Masuk</title>
    </head>
    <body>
        <h2>Log Masuk Sistem</h2>
        <?php if($error != "") { echo "<p style='color:red;'>$error</p>"; } ?>
        
        <form method="post" action="">
            Nama Pengguna:<br>
            <input type="text" name="username" required><br><br>
            Kata Laluan:<br>
            <input type="password" name="password" required><br><br>
            <input type="submit" value="Log Masuk">
        </form>
        <p>Belum ada akaun? <a href="register.php">Daftar sekarang</a></p>
    </body>
</html>
