<?php

class CivitasAkademika
{
    protected string $nama;
    protected string $email;

    public function __construct(string $nama, string $email)
    {
        $this->nama = $nama;
        $this->email = $email;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function perkenalan(): string
    {
        return "Halo, saya {$this->nama} ({$this->email}).";
    }

    public function peran(): string
    {
        return 'Civitas Akademika';
    }
}