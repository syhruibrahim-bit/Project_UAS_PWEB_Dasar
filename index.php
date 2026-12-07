
<?php
include 'koneksi.php';
require_once 'layout.php';
require_once 'tabel.php';

$query_urgensi = mysqli_query($conn, "
    SELECT
        SUM(CASE WHEN LOWER(urgensi) = 'rendah' THEN 1 ELSE 0 END) AS rendah,
        SUM(CASE WHEN LOWER(urgensi) = 'sedang' THEN 1 ELSE 0 END) AS sedang,
        SUM(CASE WHEN LOWER(urgensi) = 'tinggi' THEN 1 ELSE 0 END) AS tinggi
    FROM laporan
");

$urgensi = mysqli_fetch_assoc($query_urgensi);

$rendah = $urgensi['rendah'];
$sedang = $urgensi['sedang'];
$tinggi = $urgensi['tinggi'];

// Mengambil 5 laporan terbaru
$terbaru = mysqli_query($conn,
    "SELECT * FROM laporan ORDER BY id DESC LIMIT 3"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporKampus</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php navbar(); ?>

    <!-- BANNER -->

    <div class="banner">

        <h1>Laporkan Kerusakan Fasilitas Kampus</h1>

        <p>
            Bantu menjaga fasilitas kampus tetap nyaman
            dengan melaporkan kerusakan yang kamu temukan.
        </p>

        <a href="form.php" class="tombol">Buat Laporan</a>
        <a href="data.php" class="tombol-kedua">Lihat Laporan</a>

    </div>


    <!-- TINGKAT URGENSI LAPORAN -->

    <div class="statistik">

        <h2>Tingkat Urgensi Laporan</h2>

        <div class="statistik-container">

            <div class="statistik-card urgensi-rendah">
                <h3><?= $rendah; ?></h3>
                <p>Rendah</p>
            </div>

            <div class="statistik-card urgensi-sedang">
                <h3><?= $sedang; ?></h3>
                <p>Sedang</p>
            </div>

            <div class="statistik-card urgensi-tinggi">
                <h3><?= $tinggi; ?></h3>
                <p>Tinggi</p>
            </div>

        </div>

    </div>


    <!-- LAPORAN TERBARU -->

<div class="laporan-terbaru">

    <h2>Laporan Terbaru</h2>

    <?php tabel(3, false, true); ?>

</div>

    <!-- FOOTER -->

<?php footer(); ?>

</body>
</html>
 <!-- aman -->