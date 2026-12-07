
<?php
include 'koneksi.php';
require_once 'layout.php';
require_once 'tabel.php';

// Mengambil seluruh data laporan
$query = "SELECT * FROM laporan ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Laporan - LaporKampus</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- NAVBAR -->

    <?php navbar(); ?>

    <!-- KONTEN RIWAYAT LAPORAN -->

    <div class="riwayat-container">

        <!-- TABEL RIWAYAT LAPORAN -->

        <?php tabel(null, true, false); ?>
    </div>
    
    <!-- FOOTER -->
    <?php footer(); ?>                    

</body>

</html>