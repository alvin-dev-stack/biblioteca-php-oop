<?php

require_once __DIR__ . '/LibroRepositoryInterface.php';

class InMemoryLibroRepository implements LibroRepositoryInterface
{
    /** @var Libro[] */
    private array $libros = [];

    public function agregar(Libro $libro): void
    {
        $this->libros[$libro->getId()] = $libro;
    }

    public function actualizar(Libro $libro): void
    {
        $this->libros[$libro->getId()] = $libro;
    }

    public function eliminar(int $id): void
    {
        unset($this->libros[$id]);
    }

    public function buscarPorId(int $id): ?Libro
    {
        return $this->libros[$id] ?? null;
    }

    public function buscarTodos(): array
    {
        return array_values($this->libros);
    }

    public function buscarPorTitulo(string $titulo): array
    {
        return array_values(array_filter($this->libros, function (Libro $l) use ($titulo) {
            return stripos($l->getTitulo(), $titulo) !== false;
        }));
    }

    public function buscarPorAutor(string $nombreAutor): array
    {
        return array_values(array_filter($this->libros, function (Libro $l) use ($nombreAutor) {
            return stripos($l->getAutor()->getNombre(), $nombreAutor) !== false;
        }));
    }

    public function buscarPorCategoria(string $nombreCategoria): array
    {
        return array_values(array_filter($this->libros, function (Libro $l) use ($nombreCategoria) {
            return stripos($l->getCategoria()->getNombre(), $nombreCategoria) !== false;
        }));
    }
}
