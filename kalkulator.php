<?php
echo "==== KALKULATOR NILAI MAHASISWA UPA-TIK ====\n";

// Meminta pengguna memasukkan nama dan nilai
$nama = readline("Masukkan Nama Anda : ");
$inputNilai = readline("Masukkan Nilai Akhir Anda (0-100) :" );

// Memastikan input berupa angka dan berada pada rentang 0-100
if (!is_numeric($inputNilai) || $inputNilai < 0 || $inputNilai > 100) {
    echo "Error: Data Yang Anda Masukkan Tidak Valid!!";
    exit;
}

$nilai = (int) $inputNilai;

// Menentukan predikat berdasarkan nilai 
if ($nilai >= 85) {
    $predikat = "A";
}
elseif ($nilai >= 70) {
    $predikat = "B";
}
elseif ($nilai >= 55) {
    $predikat = "C";
}
elseif ($nilai >= 40) {
    $predikat = "D";
}
else {
    $predikat = "E";
}

// Menentukan status kelulusan dengan nilai minimal 55
if ($nilai >= 55 ) {
    $status = "LULUS";
}
else {
    $status = "TIDAK LULUS";
}

// Menampilkan hasil evaluasi mahasiswa
echo "\nHasil Evaluasi:\n";
echo "Mahasiswa atas nama " . $nama . " mendapatkan nilai " . $nilai . ".\n";
echo "Predikat : " . $predikat . "\n";
echo "Status : " . $status . "\n";
echo "=============================================\n";



