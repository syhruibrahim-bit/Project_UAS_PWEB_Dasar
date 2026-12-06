
<?php
include 'koneksi.php';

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

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            <h2>LaporKampus</h2>
        </div>

        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="form.php">Buat Laporan</a></li>
            <li><a href="data.php">Data Laporan</a></li>

            <li class="dropdown">
                <details>
                    <summary>Kategori</summary>

                    <ul class="dropdown-content">
                        <li><a href="kategori.php?kategori=elektronik">Elektronik</a></li>
                        <li><a href="kategori.php?kategori=perabot">Perabot</a></li>
                        <li><a href="kategori.php?kategori=kelistrikan">Kelistrikan</a></li>
                        <li><a href="kategori.php?kategori=bangunan">Bangunan</a></li>
                        <li><a href="kategori.php?kategori=sanitasi">Sanitasi</a></li>
                        <li><a href="kategori.php?kategori=komputer-jaringan">Komputer dan Jaringan</a></li>
                    </ul>
                </details>
            </li>
        </ul>

    </div>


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

    <div class="tabel-container">

        <table class="tabel-riwayat">

            <tr>
                <th>No</th>
                <th>Nama Pelapor</th>
                <th>Lokasi</th>
                <th>Fasilitas</th>
                <th>Urgensi</th>
                <th>Tanggal</th>
            </tr>

            <?php if (mysqli_num_rows($terbaru) > 0) { ?>

                <?php
                $no = 1;

                while ($row = mysqli_fetch_assoc($terbaru)) {
                ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_pelapor']); ?></td>
                        <td><?= htmlspecialchars($row['lokasi']); ?></td>
                        <td><?= htmlspecialchars($row['nama_fasilitas']); ?></td>
                        <td>
                            <?php
                            $urgensi = strtolower($row['urgensi']);

                            if ($urgensi == 'rendah') {
                                echo '<span class="badge-rendah">Rendah</span>';
                            } elseif ($urgensi == 'sedang') {
                                echo '<span class="badge-sedang">Sedang</span>';
                            } elseif ($urgensi == 'tinggi') {
                                echo '<span class="badge-tinggi">Tinggi</span>';
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">Belum ada laporan.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="data.php" class="lihat-semua">
        Lihat Semua Laporan
    </a>

</div>

    <!-- FOOTER -->

    <div class="footer">

        <p>
            &copy; 2026 LaporKampus - Universitas Negeri Gorontalo
        </p>

    </div>

</body>
</html>
 <!-- aman -->