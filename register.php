<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Sulitkan kata laluan

    $sql = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";//ikut nama jadual dlm database

    if (mysqli_query($conn, $sql)) {
        echo "Pendaftaran berjaya! <a href='login.php'>Log masuk di sini</a>";
    } else {
        echo "Ralat: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akaun</title>
</head>
<body>
    <h2>Daftar Pengguna Baharu</h2>
    <form method="post" action="">
        Nama Pengguna:<br>
        <input type="text" name="username" required><br><br>
        Kata Laluan:<br>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Daftar">
    </form>
</body>
</html>
