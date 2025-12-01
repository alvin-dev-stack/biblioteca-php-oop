<?php

require_once __DIR__ . '/PrestamoRepositoryInterface.php';

class InMemoryPrestamoRepository implements PrestamoRepositoryInterface
{
    /** @var Prestamo[] */
    private array $prestamos = [];

    public function agregar(Prestamo $prestamo): void
    {
        $this->prestamos[$prestamo->getId()] = $prestamo;
    }

    public function buscarPrestamosActivosPorLibro(int $idLibro): array
    {
        return array_values(array_filter($this->prestamos, function (Prestamo $p) use ($idLibro) {
            return $p->estaActivo() && $p->getLibro()->getId() === $idLibro;
        }));
    }

    public function buscarPrestamosActivosPorUsuario(int $idUsuario): array
    {
        return array_values(array_filter($this->prestamos, function (Prestamo $p) use ($idUsuario) {
            return $p->estaActivo() && $p->getUsuario()->getId() === $idUsuario;
        }));
    }

    public function buscarPorId(int $id): ?Prestamo
    {
        return $this->prestamos[$id] ?? null;
    }
}
