<?php

require_once 'Mahasiswa.php';
require_once 'Produk.php';

$mahasiswa1 = new Mahasiswa(
    '24.24.033015',
    'Fajar Danuarta',
    'Pendidikan Teknologi Informasi',
    3.80
);

$mahasiswa2 = new Mahasiswa(
    '24.24.033016',
    'Andi Pratama',
    'Pendidikan Teknologi Informasi',
    3.20
);

$mahasiswa3 = new Mahasiswa(
    '24.24.033017',
    'Budi Santoso',
    'Pendidikan Teknologi Informasi',
    2.90
);

$daftarMahasiswa = [
    $mahasiswa1,
    $mahasiswa2,
    $mahasiswa3
];

echo "=== DATA MAHASISWA ===\n\n";

foreach ($daftarMahasiswa as $mahasiswa) {
    echo $mahasiswa->info();
    echo "Predikat: " . $mahasiswa->predikat() . "\n";
    echo "-------------------------\n";
}

$produk = new Produk('Buku PHP', 5000, 3);

echo "\n=== DATA PRODUK ===\n";
echo "Nama Produk: {$produk->nama}\n";
echo "Harga: {$produk->harga}\n";
echo "Stok: {$produk->stok}\n";
echo "Total Nilai: " . $produk->totalNilai() . "\n";
