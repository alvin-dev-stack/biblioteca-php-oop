<?php

require_once __DIR__ . '/Persona.php';

class Autor extends Persona
{
    private ?string $nacionalidad;

    public function __construct(int $id, string $nombre, ?string $nacionalidad = null)
    {
        parent::__construct($id, $nombre);
        $this->nacionalidad = $nacionalidad;
    }

    public function getNacionalidad(): ?string
    {
        return $this->nacionalidad;
    }

    public function setNacionalidad(?string $nacionalidad): void
    {
        $this->nacionalidad = $nacionalidad;
    }
}
