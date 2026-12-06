<?php
include 'koneksi.php';

// Menghitung tingkat urgensi laporan
$rendah = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS jml FROM laporan WHERE LOWER(urgensi) = 'rendah'"
))['jml'];

$sedang = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS jml FROM laporan WHERE LOWER(urgensi) = 'sedang'"
))['jml'];

$tinggi = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS jml FROM laporan WHERE LOWER(urgensi) = 'tinggi'"
))['jml'];

// Mengambil 5 laporan terbaru
$terbaru = mysqli_query($conn,
    "SELECT * FROM laporan ORDER BY id DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LaporKampus</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR -->

<div class="navbar">

    <!-- LOGO -->
    <div class="logo">
        <h2>LaporKampus</h2>
    </div>

    <!-- MENU NAVBAR -->
    <ul>

        <li>
            <a href="index.php">Beranda</a>
        </li>

        <li>
            <a href="form.php">Buat Laporan</a>
        </li>

        <li>
            <a href="data.php">Data Laporan</a>
        </li>

        <!-- DROPDOWN KATEGORI -->
        <li class="dropdown">

            <details>
                <summary>Kategori</summary>

                <ul class="dropdown-content">

                    <li>
                        <a href="kategori.php?kategori=elektronik">
                            Elektronik
                        </a>
                    </li>

                    <li>
                        <a href="kategori.php?kategori=perabot">
                            Perabot
                        </a>
                    </li>

                    <li>
                        <a href="kategori.php?kategori=kelistrikan">
                            Kelistrikan
                        </a>
                    </li>

                    <li>
                        <a href="kategori.php?kategori=bangunan">
                            Bangunan
                        </a>
                    </li>

                    <li>
                        <a href="kategori.php?kategori=sanitasi">
                            Sanitasi
                        </a>
                    </li>

                    <li>
                        <a href="kategori.php?kategori=komputer-jaringan">
                            Komputer dan Jaringan
                        </a>
                    </li>

                </ul>

            </details>

        </li>

    </ul>

</div>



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

        <!-- URGENSI RENDAH -->
        <div class="statistik-card urgensi-rendah">
            <h3><?= $rendah; ?></h3>
            <p>Rendah</p>
        </div>

        <!-- URGENSI SEDANG -->
        <div class="statistik-card urgensi-sedang">
            <h3><?= $sedang; ?></h3>
            <p>Sedang</p>
        </div>

        <!-- URGENSI TINGGI -->
        <div class="statistik-card urgensi-tinggi">
            <h3><?= $tinggi; ?></h3>
            <p>Tinggi</p>
        </div>

    </div>

</div>


    <!-- LAPORAN TERBARU -->
    <div class="laporan-terbaru">

        <h2>Laporan Terbaru</h2>

        <table>

            <tr>
                <th>No</th>
                <th>Fasilitas</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>

            <?php if (mysqli_num_rows($terbaru) > 0) : ?>

                <?php $no = 1; while ($row = mysqli_fetch_assoc($terbaru)) : ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_fasilitas']); ?></td>
                        <td><?= htmlspecialchars($row['lokasi']); ?></td>
                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                        <td><?= htmlspecialchars($row['status']); ?></td>
                    </tr>

                <?php endwhile; ?>

            <?php else : ?>

                <tr>
                    <td colspan="5">Belum ada laporan.</td>
                </tr>

            <?php endif; ?>

        </table>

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
