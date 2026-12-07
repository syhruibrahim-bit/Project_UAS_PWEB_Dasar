<style>

/* NAVBAR */

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 8%;
    background-color: white;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo h2 {
    color: #550000;
}

.navbar > ul {
    display: flex;
    align-items: center;
    gap: 25px;
    list-style: none;
}

.navbar a {
    color: #333333;
    font-weight: bold;
    text-decoration: none;
}

.navbar a:hover,
.dropdown summary:hover {
    color: #550000;
}

/* DROPDOWN KATEGORI */

.dropdown {
    position: relative;
}

.dropdown summary {
    list-style: none;
    cursor: pointer;
    color: #333333;
    font-weight: bold;
}

.dropdown summary::-webkit-details-marker {
    display: none;
}

.dropdown summary::after {
    content: " ▾";
}

.navbar .dropdown-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 220px;
    margin-top: 10px;
    padding: 8px 0;
    background-color: white;
    list-style: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    border-radius: 6px;
    z-index: 100;
}

.dropdown details[open] .dropdown-content {
    display: block;
}

.navbar .dropdown-content a {
    display: block;
    padding: 12px 16px;
    font-weight: normal;
}

.navbar .dropdown-content a:hover {
    background-color: #f5eeee;
    color: #550000;
}

/* FOOTER */

.footer {
    padding: 25px;
    margin-top: 40px;
    background-color: #550000;
    color: white;
    text-align: center;
}
</style>

<?php

// FUNGSI NAVBAR
function navbar() {
?>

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

<?php
}

// FUNGSI FOOTER
function footer() {
?>

    <!-- FOOTER -->
    <div class="footer">

        <p>
            &copy; 2026 LaporKampus - Universitas Negeri Gorontalo
        </p>

    </div>

<?php
}
?>