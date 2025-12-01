<?php

require_once __DIR__ . '/Entidad.php';
require_once __DIR__ . '/Libro.php';
require_once __DIR__ . '/Usuario.php';

class Prestamo extends Entidad
{
    private Libro $libro;
    private Usuario $usuario;
    private DateTime $fechaPrestamo;
    private ?DateTime $fechaDevolucion;

    public function __construct(
        int $id,
        Libro $libro,
        Usuario $usuario,
        DateTime $fechaPrestamo,
        ?DateTime $fechaDevolucion = null
    ) {
        parent::__construct($id);
        $this->libro = $libro;
        $this->usuario = $usuario;
        $this->fechaPrestamo = $fechaPrestamo;
        $this->fechaDevolucion = $fechaDevolucion;
    }

    public function getLibro(): Libro
    {
        return $this->libro;
    }

    public function getUsuario(): Usuario
    {
        return $this->usuario;
    }

    public function getFechaPrestamo(): DateTime
    {
        return $this->fechaPrestamo;
    }

    public function getFechaDevolucion(): ?DateTime
    {
        return $this->fechaDevolucion;
    }

    public function marcarDevuelto(): void
    {
        $this->fechaDevolucion = new DateTime();
        $this->libro->marcarComoDisponible();
    }

    public function estaActivo(): bool
    {
        return $this->fechaDevolucion === null;
    }
}
