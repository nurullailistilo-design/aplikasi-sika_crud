<?php

require_once __DIR__ . '/CivitasAkademika.php';

class Dosen extends CivitasAkademika
{
    private string $nidn;

    public function __construct(string $nama, string $email, string $nidn)
    {
        parent::__construct($nama, $email);
        $this->nidn = $nidn;
    }

    public function getNidn(): string
    {
        return $this->nidn;
    }

    // Method khusus Dosen
    public function infoDosen(): string
    {
        return "NIDN {$this->nidn}.";
    }

    // Override method dari parent
    public function peran(): string
    {
        return 'Dosen';
    }

    public function perkenalan(): string
    {
        return parent::perkenalan() . ' Saya ' . $this->peran() . ' dengan ' . $this->infoDosen();
    }
}   