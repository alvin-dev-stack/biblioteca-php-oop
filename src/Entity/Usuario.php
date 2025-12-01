<?php

require_once __DIR__ . '/Persona.php';

class Usuario extends Persona
{
    // Aquí puedes agregar más propiedades si quieres (email, rol, etc.)
    // Por ahora el usuario solo hereda lo que Persona ya tiene.

    public function __construct(int $id, string $nombre)
    {
        parent::__construct($id, $nombre);
    }
}
