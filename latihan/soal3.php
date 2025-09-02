<?php
// Soal 3: Hitung total belanja + diskon
$totalBelanja = 300000; // ubah sesuai input belanja
$diskon = 0;

if ($totalBelanja >= 500000) {
    $diskon = 0.20;
} elseif ($totalBelanja >= 250000) {
    $diskon = 0.10;
} else {
    $diskon = 0;
}

$totalBayar = $totalBelanja - ($totalBelanja * $diskon);

echo "Total Belanja: Rp" . number_format($totalBelanja, 0, ',', '.') . "<br>";
echo "Diskon: " . ($diskon * 100) . "%<br>";
echo "Total Bayar: Rp" . number_format($totalBayar, 0, ',', '.');
?>