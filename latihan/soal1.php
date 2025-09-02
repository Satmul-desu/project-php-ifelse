<?php
// Soal 1: Menentukan hasil ujian
$nilai = 78; // ubah sesuai input nilai

if ($nilai >= 90) {
    echo "Lulus dengan predikat A";
} elseif ($nilai >= 75) {
    echo "Lulus dengan predikat B";
} elseif ($nilai >= 60) {
    echo "Lulus dengan predikat C";
} else {
    echo "Tidak Lulus";
}
?>