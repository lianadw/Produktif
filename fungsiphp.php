<?php
// 1. Fungsi untuk menentukan bilangan terbesar
function terbesar($a, $b) {
    if ($a > $b) {
        return $a;
    } else {
        return $b;
    }
}
echo "Bilangan terbesar dari 100 dan 150 adalah: " . terbesar(100, 150);
echo "<br><br>";

// 2. Menampilkan tanggal dengan getdate()
$tgl = getdate();
echo "Tanggal sekarang (getdate): " . $tgl['mday'] . "-" . $tgl['mon'] . "-" . $tgl['year'];
echo "<br><br>";

// 3. Menampilkan tanggal dengan date()
echo "Tanggal sekarang (date): " . date('d-F-Y');
?>
