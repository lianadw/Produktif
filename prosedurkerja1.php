<?php
// 1. Login sederhana
$user = "Liana Dewi Triantoko";
$pass = "12345";

if ($user == "Liana Dewi Triantoko" && $pass == "12345") {
    echo "Login berhasil!<br>";
} else {
    echo "Login gagal!<br>";
}

// 2. Cek umur
$umur = 20;
if ($umur < 12) {
    echo "Kategori: Anak-anak<br>";
} elseif ($umur < 18) {
    echo "Kategori: Remaja<br>";
} else {
    echo "Kategori: Dewasa<br>";
}

// 3. Cek nilai ujian
$nilai = 90;
if ($nilai >= 70) {
    echo "Status: Lulus<br>";
} else {
    echo "Status: Tidak Lulus<br>";
}

// 4. Diskon belanja
$totalBelanja = 150000;
if ($totalBelanja >= 100000) {
    echo "Anda mendapat diskon!<br>";
} else {
    echo "Belanja lagi untuk mendapatkan diskon<br>";
}

// 5. Cek hari
$hari = "Senin";
switch ($hari) {
    case "Senin":
        echo "Semangat kuliah, ini hari Senin!<br>";
        break;
    case "Jumat":
        echo "Hari ini Jumat, waktunya persiapan weekend!<br>";
        break;
    default:
        echo "Hari biasa, tetap semangat!<br>";
        break;
}
?>
