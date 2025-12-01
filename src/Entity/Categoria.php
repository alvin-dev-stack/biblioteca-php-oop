<?php

require_once __DIR__ . '/Entidad.php';

class Categoria extends Entidad
{
    private string $nombre;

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
