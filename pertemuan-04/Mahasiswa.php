<?php
declare(strict_types=1);

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi = "Pendidikan Teknologi Informasi",
        public float $ipk = 0.0
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        return "NIM: {$this->nim}, Nama: {$this->nama}, Prodi: {$this->prodi}, IPK: {$this->ipk}";
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.50) {
            return "Cumlaude";
        } elseif ($this->ipk >= 3.00) {
            return "Sangat Memuaskan";
        }

        return "Memuaskan";
    }
}