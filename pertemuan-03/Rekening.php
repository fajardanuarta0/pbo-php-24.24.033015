<?php

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: Rp" . $jumlah;

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: Rp" . $jumlah;

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        if ($this === $tujuan) {
            return false;
        }

        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer: Rp" . $jumlah
            . " ke " . $tujuan->pemilik;

        $tujuan->riwayat[] = "Menerima transfer: Rp" . $jumlah
            . " dari " . $this->pemilik;

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}
