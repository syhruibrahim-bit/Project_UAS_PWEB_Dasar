<?php
require_once 'layout.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Laporan - LaporKampus</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- NAVBAR -->

    <?php navbar(); ?>


    <!-- JUDUL HALAMAN -->

    <div class="judul-halaman">

        <h1>Formulir Laporan Kerusakan</h1>

    </div>


    <!-- FORM LAPORAN -->

    <div class="form-container">

        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Nama Pelapor</label>
                <input type="text" name="nama_pelapor" required>
            </div>

            <div class="form-group">
                <label>Status Mahasiswa</label>

                <div class="pilihan">
                    <input type="checkbox" name="mahasiswa_aktif" value="Ya">
                    <span>Saya merupakan mahasiswa aktif</span>
                </div>
            </div>

            <div class="form-group">
                <label>Lokasi Kerusakan</label>
                <input type="text" name="lokasi" required>
            </div>

            <div class="form-group">
                <label>Nama Fasilitas</label>
                <input type="text" name="nama_fasilitas" required>
            </div>

            <div class="form-group">
                <label>Kategori Fasilitas</label>

                <select name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Komputer dan Jaringan">Komputer dan Jaringan</option>
                    <option value="Perabot">Perabot</option>
                    <option value="Sanitasi">Sanitasi</option>
                    <option value="Kelistrikan">Kelistrikan</option>
                    <option value="Bangunan">Bangunan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tingkat Urgensi</label>

                <div class="pilihan">
                    <input type="radio" name="urgensi"
                        value="Rendah" required>
                    <span>Rendah</span>

                    <input type="radio" name="urgensi"
                        value="Sedang">
                    <span>Sedang</span>

                    <input type="radio" name="urgensi"
                        value="Tinggi">
                    <span>Tinggi</span>
                </div>
            </div>

            <div class="form-group">
                <label>Tanggal Kejadian</label>
                <input type="date" name="tanggal" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Kerusakan</label>
                <textarea name="deskripsi" rows="5" required></textarea>
            </div>

            <div class="form-group">
                <label>Foto Kerusakan (Opsional)</label>
                <input type="file" name="foto">
            </div>

            <div class="form-button">
                <button type="submit" class="btn-submit">
                    Kirim Laporan
                </button>
            </div>

        </form>

    </div>


    <!-- FOOTER -->
    <?php footer(); ?>

</body>

</html>
