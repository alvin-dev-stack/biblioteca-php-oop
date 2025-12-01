<?php

spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/src/';

    // Rutas posibles donde puede estar la clase
    $paths = [
        $baseDir . $class . '.php',
        $baseDir . 'Entity/' . $class . '.php',
        $baseDir . 'Repository/' . $class . '.php',
        $baseDir . 'Service/' . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
