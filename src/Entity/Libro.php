<?php

require_once __DIR__ . '/Entidad.php';
require_once __DIR__ . '/Autor.php';
require_once __DIR__ . '/Categoria.php';

class Libro extends Entidad
{
    private string $titulo;
    private Autor $autor;
    private Categoria $categoria;
    private bool $disponible;

    public function __construct(
        int $id,
        string $titulo,
        Autor $autor,
        Categoria $categoria,
        bool $disponible = true
    ) {
        parent::__construct($id);
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->disponible = $disponible;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getAutor(): Autor
    {
        return $this->autor;
    }

    public function setAutor(Autor $autor): void
    {
        $this->autor = $autor;
    }

    public function getCategoria(): Categoria
    {
        return $this->categoria;
    }

    public function setCategoria(Categoria $categoria): void
    {
        $this->categoria = $categoria;
    }

    public function estaDisponible(): bool
    {
        return $this->disponible;
    }

    public function marcarComoPrestado(): void
    {
        $this->disponible = false;
    }

    public function marcarComoDisponible(): void
    {
        $this->disponible = true;
    }
}
