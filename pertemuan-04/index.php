<?php
declare(strict_types=1);

require_once 'Mahasiswa.php';
require_once 'Produk.php';
require_once 'Semester.php';
require_once 'Predikat.php';

echo "=== LAB 4: STATIC, KONSTANTA, DAN FITUR OOP PHP 8 ===\n\n";

echo "=== 1. DATA MAHASISWA ===\n";

$m1 = new Mahasiswa('001', 'Andi', 'PTI', 3.80);
$m2 = new Mahasiswa('002', 'Budi', 'PTI', 3.20);
$m3 = new Mahasiswa('003', 'Citra', 'PTI', 2.90);

echo $m1->info() . "\n";
echo "Predikat: " . $m1->predikat() . "\n\n";

echo $m2->info() . "\n";
echo "Predikat: " . $m2->predikat() . "\n\n";

echo $m3->info() . "\n";
echo "Predikat: " . $m3->predikat() . "\n\n";

echo "=== 2. STATIC COUNTER ===\n";
echo "Jumlah object Mahasiswa: " . Mahasiswa::getJumlah() . "\n\n";

echo "=== 3. KONSTANTA ===\n";
echo "Batas maksimal SKS: " . Mahasiswa::BATAS_SKS . "\n\n";

echo "=== 4. ENUM SEMESTER ===\n";
$semester = Semester::from('ganjil');
echo "Semester: " . $semester->value . "\n";
echo "Semester berikutnya: " . Semester::Genap->value . "\n\n";

echo "=== 5. ENUM PREDIKAT ===\n";
echo Predikat::Cumlaude->label() . "\n";
echo Predikat::SangatMemuaskan->label() . "\n";
echo Predikat::Memuaskan->label() . "\n\n";

echo "=== 6. DATA PRODUK ===\n";
$produk = new Produk('Buku PHP', 5000, 3);
echo "Nama: " . $produk->nama . "\n";
echo "Harga: Rp" . $produk->harga . "\n";
echo "Stok: " . $produk->stok . "\n";
echo "Total nilai: Rp" . $produk->totalNilai() . "\n\n";

// Contoh akses readonly yang menghasilkan Error:
// $m1->nim = '999';
// Error: Cannot modify readonly property Mahasiswa::$nim

echo "=== PENGUJIAN SELESAI ===\n";