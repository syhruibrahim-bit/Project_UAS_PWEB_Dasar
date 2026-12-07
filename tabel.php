
<style>

/* TABEL LAPORAN */

/*tabel*/

.tabel-container {
    overflow-x: auto;
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07);
}

.tabel-header {
    padding: 22px;
    border-bottom: 1px solid #eeeeee;
}

.tabel-header h3 {
    color: #550000;
}

.tabel-riwayat {
    width: 100%;
    min-width: 800px;
    border-collapse: collapse;
}

.tabel-riwayat th,
.tabel-riwayat td {
    padding: 15px;
    text-align: left;
    font-size: 14px;
}

.tabel-riwayat th {
    background-color: #f7f3f3;
    color: #550000;
}

.tabel-riwayat td {
    border-bottom: 1px solid #eeeeee;
}

.data-kosong {
    padding: 60px 20px !important;
    text-align: center;
}

.kosong-icon {
    margin-bottom: 10px;
    font-size: 35px;
}

.data-kosong p {
    margin-bottom: 8px;
    color: #444444;
    font-weight: bold;
}

.data-kosong span {
    color: #888888;
    font-size: 13px;
}

/* BADGE URGENSI */

.badge-rendah,
.badge-sedang,
.badge-tinggi {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
}

.badge-rendah {
    background-color: #e8f5e9;
    color: #1b5e20;
}

.badge-sedang {
    background-color: #fff8e1;
    color: #795500;
}

.badge-tinggi {
    background-color: #ffebee;
    color: #b71c1c;
}

</style>

<?php

function tabel($limit = null, $judul = false, $tombol = false) {

    global $conn;

    // Mengambil data laporan
    $query = "SELECT * FROM laporan ORDER BY id DESC";

    // Jika limit diberikan, batasi jumlah data
    if ($limit !== null) {
        $query .= " LIMIT " . (int)$limit;
    }

    $result = mysqli_query($conn, $query);
    ?>

    <?php if ($judul) : ?>
        <div class="tabel-header">
            <h3>Daftar Riwayat Laporan</h3>
        </div>
    <?php endif; ?>

    <div class="tabel-container">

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

                <?php if ($result && mysqli_num_rows($result) > 0) : ?>

                    <?php $no = 1; ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>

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
                            <div class="kosong-icon">&#128196;</div>
                            <p>Belum ada laporan</p>
                            <span>Data laporan akan ditampilkan di sini.</span>
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <?php if ($tombol) : ?>
        <a href="data.php" class="lihat-semua">
            Lihat Semua Laporan
        </a>
    <?php endif; ?>

    <?php
}
?>
