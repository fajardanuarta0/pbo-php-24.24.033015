<?php

require_once 'Pegawai.php';

class Honorer extends Pegawai
{
    public function __construct(string $nama, float $gajiPerJam, private int $jamKerja)
    {
        parent::__construct($nama, $gajiPerJam);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() * $this->jamKerja;
    }
}