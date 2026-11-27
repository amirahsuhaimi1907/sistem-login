<?php
session_start();

// Sekat jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maklumat Tempahan Blok N</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f8ff; /* Warna biru pastel */
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            padding: 20px;
            background-color: #4682b4;
            color: white;
        }
        .header .logo img {
            width: 220px;
            height: 170px;
        }
        .header .title {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            flex-grow: 1;
            margin: 0;
        }
        .header .buttons {
            display: flex;
            gap: 10px;
        }
        .header .buttons a {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #5f9ea0;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }
        .header .buttons a:hover {
            background-color: #0073e6;
        }
        .table-container {
            margin: 20px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .table-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #4682b4;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table tr:hover {
            background-color: #e0f7fa;
        }
        .button-group {
            display: flex;
            gap: 10px;
        }
        .button-group a {
            padding: 5px 10px;
            background-color: #28a745; /* Hijau untuk Edit */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }
        .button-group a.delete {
            background-color: #dc3545; /* Merah untuk Delete */
        }
        .button-group a:hover {
            opacity: 0.9;
        }
        .extra-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .extra-buttons button, .extra-buttons a {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .extra-buttons button:hover, .extra-buttons a:hover {
            background-color: #0056b3;
        }
        footer {
            background-color: #4682b4; /* Sama dengan header */
            color: white;
            text-align: center;
            padding: 10px 20px;
            width: 100%;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1); /* Kesan bayangan atas */
        }
        footer a {
            color: #e0f7fa;
            text-decoration: none;
            font-weight: bold;
        }
        footer a:hover {
            color: #ffffff; /* Lebih cerah semasa hover */
        }
        /* CSS to hide elements during print */
        @media print {
            .header .buttons, .extra-buttons, table th:last-child, table td:last-child {
                display: none; /* Hide buttons and the Tindakan column */
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo">
            <img src="logo1.png" alt="LOGO IPG">
        </div>
        <div class="title">SISTEM TEMPAHAN IPGK PM</div>
        <div class="buttons">
        
            <a href="javascript:history.back()">KEMBALI</a>
            <a href="logout.php">LOG KELUAR</a>
            
        </div>
    </div>
    
    <div class="table-container">
        <div class="table-title">Rekod Penggunaan Blok N</div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori Pemohon</th>
                    <th>Nama Pemohon</th>
                    <th>Nama Program/Tajuk Mesyuarat</th>
                    <th>Jabatan/Unit/Agensi</th>
                    <th>Tarikh Penggunaan</th>
                    <th>Masa Penggunaan</th>
                    <th>Nombor Telefon</th>
                    <th>Catatan</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $conn = new mysqli("localhost", "root", "", "ipgkpm");
                if ($conn->connect_error) {
                    die("Sambungan gagal: " . $conn->connect_error);
                }
                $user_id = $_SESSION['user_id'];
                $role = $_SESSION['role'];
                
                if ($role === 'admin') {
                    $sql = "SELECT * FROM tempahanblokN";
                    $stmt = $conn->prepare($sql);
                } else {
                    $sql = "SELECT * FROM tempahanblokN WHERE user_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $user_id);
                }
                
$stmt->execute();
$result = $stmt->get_result();
$bil = 1;


while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>" . $bil++ . "</td> <!-- Ini nombor siri -->
        <td>" . $row['kategori'] . "</td>
        <td>" . $row['nama_pemohon'] . "</td>
        <td>" . $row['tajuk'] . "</td>
        <td>" . $row['jabatan'] . "</td>
        <td>" . $row['tarikh'] . "</td>
        <td>" . $row['masa'] . "</td>
        <td>" . $row['nombor_telefon'] . "</td>
        <td>" . $row['catatan'] . "</td>
        <td>
            <div class='button-group'>
                <a href='editblokN.php?id=" . $row['id'] . "'>Sunting</a>
                <a href='deleteblokN.php?id=" . $row['id'] . "' class='delete'>Padam</a>
                <a href='#' onclick='printRow(this)' style='background-color:#17a2b8;'>Cetak</a>
            </div>
        </td>
    </tr>";
}
                $conn->close();
                ?>
            </tbody>
        </table>
        <div class="extra-buttons">
            <a href="tempahanblokN.php">Tambah Tempahan</a> 
            <button onclick="window.print()">Cetak Semua</button>
        </div>
    </div>
    <script>
    function printRow(button) {
    const row = button.closest('tr');
    const cells = row.querySelectorAll('td');

    const newWindow = window.open('', '', 'width=800,height=600');
    newWindow.document.write(`
        <html>
        <head>
            <title>Cetak Rekod</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                .header { text-align: center; margin-bottom: 20px; }
                .header img { width: 120px; height: auto; }
                h2 { margin: 10px 0 0 0; font-size: 22px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #000; padding: 8px; text-align: left; }
            </style>
        </head>
        <body>
            <div class="header">
                <img src="logo1.png" alt="Logo IPG">
                <h2>Rekod Penggunaan Blok N</h2>
            </div>
            <table>
                <tr><th>ID</th><td>${cells[0].textContent}</td></tr>
                <tr><th>Kategori Pemohon</th><td>${cells[1].textContent}</td></tr>
                <tr><th>Nama Pemohon</th><td>${cells[2].textContent}</td></tr>
                <tr><th>Nama Program/Tajuk Mesyuarat</th><td>${cells[3].textContent}</td></tr>
                <tr><th>Jabatan/Unit/Agensi</th><td>${cells[4].textContent}</td></tr>
                <tr><th>Tarikh Penggunaan</th><td>${cells[5].textContent}</td></tr>
                <tr><th>Masa Penggunaan</th><td>${cells[6].textContent}</td></tr>
                <tr><th>Nombor Telefon</th><td>${cells[7].textContent}</td></tr>
                <tr><th>Catatan</th><td>${cells[8].textContent}</td></tr>
            </table>
            <script>
                window.onload = function() {
                    window.print();
                    setTimeout(() => window.close(), 500);
                };
            <\/script>
        </body>
        </html>
        
    `);
    newWindow.document.close();
}
</script>
<footer>
        <p>Hakcipta ©️ 2025 IPGMK PM. Hak Cipta Terpelihara.</p>
        <p>Hubungi Kami: <a href="mailto:ipgkpm@ipgm.edu.my">ipgkpm@ipgm.edu.my</a> | +60 282 4827</p>
        <p>Ikuti Kami: 
            <a href="https://www.facebook.com/ipgkpm.melaka/?locale=ms_MY">Facebook</a>
        </p>
    </footer>
</body>
</html>
