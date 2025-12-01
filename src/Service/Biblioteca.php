<?php

require_once __DIR__ . '/../Repository/LibroRepositoryInterface.php';
require_once __DIR__ . '/../Repository/PrestamoRepositoryInterface.php';
require_once __DIR__ . '/../Entity/Usuario.php';
require_once __DIR__ . '/../Entity/Prestamo.php';

class Biblioteca
{
    private LibroRepositoryInterface $libroRepo;
    private PrestamoRepositoryInterface $prestamoRepo;
    private int $nextLibroId = 1;
    private int $nextPrestamoId = 1;

    public function __construct(
        LibroRepositoryInterface $libroRepo,
        PrestamoRepositoryInterface $prestamoRepo
    ) {
        $this->libroRepo = $libroRepo;
        $this->prestamoRepo = $prestamoRepo;
    }

    // ---------- LIBROS ----------

    public function agregarLibro(string $titulo, Autor $autor, Categoria $categoria): Libro
    {
        $libro = new Libro($this->nextLibroId++, $titulo, $autor, $categoria, true);
        $this->libroRepo->agregar($libro);
        return $libro;
    }

    public function editarLibro(
        int $idLibro,
        ?string $nuevoTitulo = null,
        ?Autor $nuevoAutor = null,
        ?Categoria $nuevaCategoria = null
    ): ?Libro {
        $libro = $this->libroRepo->buscarPorId($idLibro);
        if (!$libro) {
            return null;
        }

        if ($nuevoTitulo !== null) {
            $libro->setTitulo($nuevoTitulo);
        }
        if ($nuevoAutor !== null) {
            $libro->setAutor($nuevoAutor);
        }
        if ($nuevaCategoria !== null) {
            $libro->setCategoria($nuevaCategoria);
        }

        $this->libroRepo->actualizar($libro);
        return $libro;
    }

    public function eliminarLibro(int $idLibro): bool
    {
        $libro = $this->libroRepo->buscarPorId($idLibro);
        if (!$libro) {
            return false;
        }
        $this->libroRepo->eliminar($idLibro);
        return true;
    }

    /**
     * @return Libro[]
     */
    public function buscarLibrosPorTitulo(string $titulo): array
    {
        return $this->libroRepo->buscarPorTitulo($titulo);
    }

    /**
     * @return Libro[]
     */
    public function buscarLibrosPorAutor(string $autor): array
    {
        return $this->libroRepo->buscarPorAutor($autor);
    }

    /**
     * @return Libro[]
     */
    public function buscarLibrosPorCategoria(string $categoria): array
    {
        return $this->libroRepo->buscarPorCategoria($categoria);
    }

    /**
     * @return Libro[]
     */
    public function listarLibros(): array
    {
        return $this->libroRepo->buscarTodos();
    }

    // ---------- PRÉSTAMOS ----------

    public function prestarLibro(int $idLibro, Usuario $usuario): ?Prestamo
    {
        $libro = $this->libroRepo->buscarPorId($idLibro);
        if (!$libro || !$libro->estaDisponible()) {
            return null; // No existe o no está disponible
        }

        // Marcar como prestado
        $libro->marcarComoPrestado();
        $this->libroRepo->actualizar($libro);

        // Crear préstamo
        $prestamo = new Prestamo(
            $this->nextPrestamoId++,
            $libro,
            $usuario,
            new DateTime()
        );
        $this->prestamoRepo->agregar($prestamo);

        return $prestamo;
    }

    public function devolverLibro(int $idPrestamo): bool
    {
        $prestamo = $this->prestamoRepo->buscarPorId($idPrestamo);
        if (!$prestamo || !$prestamo->estaActivo()) {
            return false;
        }

        $prestamo->marcarDevuelto();
        return true;
    }
}
