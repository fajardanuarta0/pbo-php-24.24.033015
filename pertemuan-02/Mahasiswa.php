<?php

declare(strict_types=1);

class Mahasiswa
{
    public string $nim;
    public string $nama;
    public string $prodi;
    public float $ipk;

    public function __construct(
        string $nim,
        string $nama,
        string $prodi,
        float $ipk
    ) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->ipk = $ipk;
    }

    public function info(): string
    {
        return "NIM: {$this->nim}\n"
            . "Nama: {$this->nama}\n"
            . "Prodi: {$this->prodi}\n"
            . "IPK: {$this->ipk}\n";
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.50) {
            return "Cumlaude";
        }

        if ($this->ipk >= 3.00) {
            return "Sangat Memuaskan";
        }

        return "Memuaskan";
    }
}
