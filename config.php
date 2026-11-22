<?php
$servername = "localhost";
$username = "root";
$password = ""; // Kosongkan jika guna XAMPP default
$dbname = "sistem_login";

// Cipta sambungan
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Semak sambungan
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}else{
    echo "Sambungan berjaya!";// Anda boleh membuang baris ini selepas ujian sambungan berjaya

}

?>
