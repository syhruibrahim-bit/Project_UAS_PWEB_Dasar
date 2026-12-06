
<?php
$kategori = $_GET['kategori'] ?? 'elektronik';

if ($kategori == "elektronik") {
    $judul = "Elektronik";
    $deskripsi = "Kategori elektronik mencakup berbagai peralatan elektronik yang digunakan untuk menunjang kegiatan belajar mengajar dan aktivitas di lingkungan kampus.";

} elseif ($kategori == "perabot") {
    $judul = "Perabot";
    $deskripsi = "Kategori perabot mencakup berbagai perlengkapan yang digunakan untuk menunjang kenyamanan dan aktivitas mahasiswa maupun staf di lingkungan kampus.";

} elseif ($kategori == "kelistrikan") {
    $judul = "Kelistrikan";
    $deskripsi = "Kategori kelistrikan mencakup fasilitas yang berhubungan dengan instalasi dan penggunaan listrik di lingkungan kampus.";

} elseif ($kategori == "bangunan") {
    $judul = "Bangunan";
    $deskripsi = "Kategori bangunan mencakup bagian fisik gedung dan ruangan kampus yang digunakan untuk menunjang berbagai kegiatan.";

} elseif ($kategori == "sanitasi") {
    $judul = "Sanitasi";
    $deskripsi = "Kategori sanitasi mencakup fasilitas kebersihan dan saluran air yang digunakan untuk menjaga kebersihan lingkungan kampus.";

} elseif ($kategori == "komputer-jaringan") {
    $judul = "Komputer dan Jaringan";
    $deskripsi = "Kategori komputer dan jaringan mencakup perangkat komputer serta fasilitas jaringan yang mendukung kegiatan akademik dan administrasi kampus.";

} else {
    $kategori = "elektronik";
    $judul = "Elektronik";
    $deskripsi = "Kategori elektronik mencakup berbagai peralatan elektronik yang digunakan untuk menunjang kegiatan belajar mengajar dan aktivitas di lingkungan kampus.";
}


// NAVIGASI LINEAR

if ($kategori == "elektronik") {
    $sebelumnya = "";
    $selanjutnya = "perabot";

} elseif ($kategori == "perabot") {
    $sebelumnya = "elektronik";
    $selanjutnya = "kelistrikan";

} elseif ($kategori == "kelistrikan") {
    $sebelumnya = "perabot";
    $selanjutnya = "bangunan";

} elseif ($kategori == "bangunan") {
    $sebelumnya = "kelistrikan";
    $selanjutnya = "sanitasi";

} elseif ($kategori == "sanitasi") {
    $sebelumnya = "bangunan";
    $selanjutnya = "komputer-jaringan";

} elseif ($kategori == "komputer-jaringan") {
    $sebelumnya = "sanitasi";
    $selanjutnya = "";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?> - LaporKampus</title>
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


    <!-- KONTEN KATEGORI -->

    <div class="kategori-container">

        <div class="kategori-header">

            <p class="kategori-label">KATEGORI FASILITAS</p>

            <h1><?php echo $judul; ?></h1>

            <p><?php echo $deskripsi; ?></p>

        </div>


        <!-- CONTOH FASILITAS -->

        <div class="kategori-content">

            <h3>Contoh Fasilitas</h3>

            <p>Berikut beberapa contoh fasilitas yang termasuk dalam kategori <?php echo $judul; ?>:</p>

            <?php if ($kategori == "elektronik") { ?>

                <ul class="contoh-fasilitas">
                    <li>Proyektor</li>
                    <li>Speaker</li>
                    <li>Mikrofon</li>
                    <li>Pendingin ruangan (AC)</li>
                </ul>

            <?php } elseif ($kategori == "perabot") { ?>

                <ul class="contoh-fasilitas">
                    <li>Meja</li>
                    <li>Kursi</li>
                    <li>Lemari</li>
                    <li>Papan tulis</li>
                </ul>

            <?php } elseif ($kategori == "kelistrikan") { ?>

                <ul class="contoh-fasilitas">
                    <li>Lampu</li>
                    <li>Stop kontak</li>
                    <li>Sakelar</li>
                    <li>Instalasi kabel listrik</li>
                </ul>

            <?php } elseif ($kategori == "bangunan") { ?>

                <ul class="contoh-fasilitas">
                    <li>Pintu</li>
                    <li>Jendela</li>
                    <li>Plafon</li>
                    <li>Lantai</li>
                </ul>

            <?php } elseif ($kategori == "sanitasi") { ?>

                <ul class="contoh-fasilitas">
                    <li>Toilet</li>
                    <li>Wastafel</li>
                    <li>Keran air</li>
                    <li>Saluran air</li>
                </ul>

            <?php } elseif ($kategori == "komputer-jaringan") { ?>

                <ul class="contoh-fasilitas">
                    <li>Komputer</li>
                    <li>Laptop</li>
                    <li>Router</li>
                    <li>Access point</li>
                    <li>Kabel LAN</li>
                </ul>

            <?php } ?>

        </div>


        <!-- NAVIGASI LINEAR -->

        <div class="kategori-navigation">

            <div class="nav-sebelumnya">

                <?php if ($sebelumnya != "") { ?>

                    <a href="kategori.php?kategori=<?php echo $sebelumnya; ?>">
                        &larr; Sebelumnya
                    </a>

                <?php } ?>

            </div>


            <div class="nav-selanjutnya">

                <?php if ($selanjutnya != "") { ?>

                    <a href="kategori.php?kategori=<?php echo $selanjutnya; ?>">
                        Selanjutnya &rarr;
                    </a>

                <?php } ?>

            </div>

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
