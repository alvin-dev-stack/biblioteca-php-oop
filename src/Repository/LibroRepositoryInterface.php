<?php

require_once __DIR__ . '/../Entity/Libro.php';

interface LibroRepositoryInterface
{
    public function agregar(Libro $libro): void;
    public function actualizar(Libro $libro): void;
    public function eliminar(int $id): void;
    public function buscarPorId(int $id): ?Libro;

    /**
     * @return Libro[]
     */
    public function buscarTodos(): array;

    /**
     * @return Libro[]
     */
    public function buscarPorTitulo(string $titulo): array;

    /**
     * @return Libro[]
     */
    public function buscarPorAutor(string $nombreAutor): array;

    /**
     * @return Libro[]
     */
    public function buscarPorCategoria(string $nombreCategoria): array;
}
