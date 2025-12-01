<?php

require_once __DIR__ . '/../Entity/Prestamo.php';

interface PrestamoRepositoryInterface
{
    public function agregar(Prestamo $prestamo): void;

    /**
     * @return Prestamo[]
     */
    public function buscarPrestamosActivosPorLibro(int $idLibro): array;

    /**
     * @return Prestamo[]
     */
    public function buscarPrestamosActivosPorUsuario(int $idUsuario): array;

    public function buscarPorId(int $id): ?Prestamo;
}
