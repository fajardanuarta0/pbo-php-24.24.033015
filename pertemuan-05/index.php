<?php

require_once 'Pegawai.php';
require_once 'Guru.php';
require_once 'Staf.php';
require_once 'Honorer.php';
require_once 'Sekolah.php';

echo "=== LAB 5: INHERITANCE & OVERRIDING ===\n\n";

$guru = new Guru("Andi", 4000000, 24);
$staf = new Staf("Budi", 3500000, 500000);
$honorer = new Honorer("Citra", 25000, 80);

echo "=== GAJI PEGAWAI ===\n";
echo $guru->info() . "\n";
echo $staf->info() . "\n";
echo $honorer->info() . "\n";

echo "\n=== PENGUJIAN TURUNAN ===\n";
var_dump($guru instanceof Pegawai);
var_dump($staf instanceof Pegawai);
var_dump($honorer instanceof Pegawai);

echo "\n=== KOMPOSISI SEKOLAH ===\n";
$sekolah = new Sekolah();
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

echo "Jumlah pegawai: " . count($sekolah->getDaftarPegawai()) . "\n";
echo "Total seluruh gaji: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";

// Contoh pelanggaran final (jangan diaktifkan):
// class PegawaiTurunan extends Pegawai
// {
//     public function info(): string
//     {
//         return "Override info";
//     }
// }
// Error: Cannot override final method Pegawai::info()

echo "\n=== PENGUJIAN SELESAI ===\n";