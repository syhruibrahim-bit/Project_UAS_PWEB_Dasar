
<?php
include 'koneksi.php';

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

    <div class="navbar">

        <div class="logo">
            <h2>LaporKampus</h2>
        </div>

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

            <li class="dropdown">

                <details>

                    <summary>Kategori</summary>

                    <ul class="dropdown-content">

                        <li>
                            <a href="kategori.php?kategori=elektronik">Elektronik</a>
                        </li>

                        <li>
                            <a href="kategori.php?kategori=perabot">Perabot</a>
                        </li>

                        <li>
                            <a href="kategori.php?kategori=kelistrikan">Kelistrikan</a>
                        </li>

                        <li>
                            <a href="kategori.php?kategori=bangunan">Bangunan</a>
                        </li>

                        <li>
                            <a href="kategori.php?kategori=sanitasi">Sanitasi</a>
                        </li>

                        <li>
                            <a href="kategori.php?kategori=komputer-jaringan">Komputer dan Jaringan</a>
                        </li>

                    </ul>

                </details>

            </li>

        </ul>

    </div>


    <!-- KONTEN RIWAYAT LAPORAN -->

    <div class="riwayat-container">

        <!-- TABEL RIWAYAT LAPORAN -->

        <div class="tabel-container">

            <div class="tabel-header">

                <h3>Daftar Riwayat Laporan</h3>

            </div>

            <table class="tabel-riwayat">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelapor</th>
                        <th>Lokasi</th>
                        <th>Fasilitas</th>
                        <th>Urgensi</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- DATA LAPORAN DARI DATABASE -->

                    <?php if (mysqli_num_rows($result) > 0) : ?>

                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>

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

                        <?php endwhile; ?>

                    <?php else : ?>

                        <tr>

                            <td colspan="6" class="data-kosong">

                                <div class="kosong-icon">
                                    &#128196;
                                </div>

                                <p>Belum ada laporan</p>

                                <span>
                                    Data laporan akan ditampilkan di sini.
                                </span>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- FOOTER -->

    <div class="footer">

        <p>
            &copy; 2026 LaporKampus.
            Sistem Pelaporan Kerusakan Fasilitas Kampus.
        </p>

    </div>

</body>

</html>
