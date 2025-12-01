<?php

require_once __DIR__ . '/Entidad.php';

abstract class Persona extends Entidad
{
    protected string $nombre;

    public function __construct(int $id, string $nombre)
    {
        parent::__construct($id);
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }
}
