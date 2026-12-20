<?php

require_once 'Rekening.php';
require_once 'Siswa.php';

echo "=== LAB 3: ENKAPSULASI ===\n\n";

$a = new Rekening('001', 'Andi');
$b = new Rekening('002', 'Budi');

echo "=== SETOR ===\n";
var_dump($a->setor(100000));
echo "Saldo Andi: Rp" . $a->getSaldo() . "\n";

echo "\n=== TARIK ===\n";
var_dump($a->tarik(20000));
echo "Saldo Andi: Rp" . $a->getSaldo() . "\n";

echo "\n=== TRANSFER ===\n";
var_dump($a->transfer($b, 30000));
echo "Saldo Andi: Rp" . $a->getSaldo() . "\n";
echo "Saldo Budi: Rp" . $b->getSaldo() . "\n";

echo "\n=== RIWAYAT TRANSAKSI ANDI ===\n";
foreach ($a->getRiwayat() as $transaksi) {
    echo "- " . $transaksi . "\n";
}

echo "\n=== PENGUJIAN VALIDASI ===\n";

echo "Setor -5: ";
var_dump($a->setor(-5));

echo "Tarik melebihi saldo: ";
var_dump($a->tarik(1000000));

echo "Transfer melebihi saldo: ";
var_dump($a->transfer($b, 1000000));

echo "\n=== DATA SISWA ===\n";

$siswa = new Siswa();

echo "Set nilai 90: ";
var_dump($siswa->setNilai(90));

echo "Nilai siswa: " . $siswa->getNilai() . "\n";

echo "Set nilai 150: ";
var_dump($siswa->setNilai(150));

echo "Nilai akhir siswa: " . $siswa->getNilai() . "\n";

// Contoh akses ilegal 1: saldo bersifat private.
// $a->saldo = 500000;

// Contoh akses ilegal 2: nilai bersifat private.
// $siswa->nilai = 150;

