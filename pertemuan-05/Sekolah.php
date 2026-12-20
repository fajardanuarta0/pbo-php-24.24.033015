<?php

require_once 'Pegawai.php';

class Sekolah
{
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    public function getDaftarPegawai(): array
    {
        return $this->daftarPegawai;
    }
}