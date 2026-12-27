<?php

require_once __DIR__ . '/CivitasAkademika.php';

class Mahasiswa extends CivitasAkademika
{
    private string $nim;
    private int $angkatan;

    public function __construct(string $nama, string $email, string $nim, int $angkatan)
    {
        parent::__construct($nama, $email);
        $this->nim = $nim;
        $this->angkatan = $angkatan;
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function getAngkatan(): int
    {
        return $this->angkatan;
    }

    // Method khusus Mahasiswa
    public function infoMahasiswa(): string
    {
        return "NIM {$this->nim}, angkatan {$this->angkatan}.";
    }

    // Override method dari parent
    public function peran(): string
    {
        return 'Mahasiswa';
    }

    public function perkenalan(): string
    {
        return parent::perkenalan() . ' Saya ' . $this->peran() . ' dengan ' . $this->infoMahasiswa();
    }
}   