<?php

class Pegawai
{
    protected string $nama;
    protected float $gajiPokok;

    public function __construct(string $nama, float $gajiPokok)
    {
        $this->nama = $nama;
        $this->gajiPokok = $gajiPokok;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        return "Nama: {$this->nama}, Gaji: Rp" . number_format($this->hitungGaji(), 0, ',', '.');
    }
}