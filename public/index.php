<?php
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../src/Repository/InMemoryLibroRepository.php';
require_once __DIR__ . '/../src/Repository/InMemoryPrestamoRepository.php';
require_once __DIR__ . '/../src/Service/Biblioteca.php';
require_once __DIR__ . '/../src/Entity/Autor.php';
require_once __DIR__ . '/../src/Entity/Categoria.php';
require_once __DIR__ . '/../src/Entity/Usuario.php';

// ---------- CREAR SERVICIO Y DATOS DE EJEMPLO ----------
$libroRepo    = new InMemoryLibroRepository();
$prestamoRepo = new InMemoryPrestamoRepository();
$biblioteca   = new Biblioteca($libroRepo, $prestamoRepo);

// Datos base
$autorBase     = new Autor(1, "Gabriel García Márquez", "Colombia");
$categoriaBase = new Categoria(1, "Realismo mágico");
$libroBase     = $biblioteca->agregarLibro("Cien años de soledad", $autorBase, $categoriaBase);

$usuarioDemo = new Usuario(1, "Juan Pérez");

// ---------- CONTROL DE ACCIONES ----------
$action            = $_GET['action'] ?? 'list';
$mensaje           = null;
$mensajeTipo       = 'success';
$resultadosBusqueda = [];
$prestamoRealizado = null;

// Procesar formularios (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'add_book':
            $titulo      = trim($_POST['titulo'] ?? '');
            $autorNombre = trim($_POST['autor_nombre'] ?? '');
            $autorNac    = trim($_POST['autor_nac'] ?? '');
            $catNombre   = trim($_POST['categoria_nombre'] ?? '');

            if ($titulo === '' || $autorNombre === '' || $catNombre === '') {
                $mensaje = "Título, autor y categoría son obligatorios.";
                $mensajeTipo = 'danger';
            } else {
                $autor     = new Autor(2, $autorNombre, $autorNac ?: null);
                $categoria = new Categoria(2, $catNombre);
                $libroNuevo = $biblioteca->agregarLibro($titulo, $autor, $categoria);
                $mensaje = "Libro '{$libroNuevo->getTitulo()}' agregado correctamente (ID {$libroNuevo->getId()}).";
            }
            break;

        case 'edit_book':
            $idLibro     = (int)($_POST['id_libro'] ?? 0);
            $nuevoTitulo = trim($_POST['nuevo_titulo'] ?? '');
            $autorNombre = trim($_POST['nuevo_autor'] ?? '');
            $autorNac    = trim($_POST['nuevo_autor_nac'] ?? '');
            $catNombre   = trim($_POST['nueva_categoria'] ?? '');

            if ($idLibro <= 0) {
                $mensaje = "Debes indicar un ID de libro válido.";
                $mensajeTipo = 'danger';
            } else {
                $nuevoAutor     = $autorNombre !== '' ? new Autor(3, $autorNombre, $autorNac ?: null) : null;
                $nuevaCategoria = $catNombre !== '' ? new Categoria(3, $catNombre) : null;
                $tituloParam    = $nuevoTitulo !== '' ? $nuevoTitulo : null;

                $libroEditado = $biblioteca->editarLibro($idLibro, $tituloParam, $nuevoAutor, $nuevaCategoria);

                if ($libroEditado) {
                    $mensaje = "Libro ID {$idLibro} editado correctamente.";
                } else {
                    $mensaje = "No se encontró un libro con ID {$idLibro}.";
                    $mensajeTipo = 'danger';
                }
            }
            break;

        case 'delete_book':
            $idLibro = (int)($_POST['id_libro'] ?? 0);
            if ($idLibro <= 0) {
                $mensaje = "Debes indicar un ID de libro válido.";
                $mensajeTipo = 'danger';
            } else {
                $ok = $biblioteca->eliminarLibro($idLibro);
                if ($ok) {
                    $mensaje = "Libro ID {$idLibro} eliminado correctamente.";
                } else {
                    $mensaje = "No se encontró un libro con ID {$idLibro}.";
                    $mensajeTipo = 'danger';
                }
            }
            break;

        case 'search':
            $tipo   = $_POST['tipo_busqueda'] ?? 'titulo';
            $termino = trim($_POST['termino'] ?? '');

            if ($termino === '') {
                $mensaje = "Ingresa un término de búsqueda.";
                $mensajeTipo = 'danger';
            } else {
                if ($tipo === 'titulo') {
                    $resultadosBusqueda = $biblioteca->buscarLibrosPorTitulo($termino);
                } elseif ($tipo === 'autor') {
                    $resultadosBusqueda = $biblioteca->buscarLibrosPorAutor($termino);
                } else {
                    $resultadosBusqueda = $biblioteca->buscarLibrosPorCategoria($termino);
                }
            }
            break;

        case 'loan_book':
            $idLibro = (int)($_POST['id_libro'] ?? 0);
            if ($idLibro <= 0) {
                $mensaje = "Debes indicar un ID de libro válido.";
                $mensajeTipo = 'danger';
            } else {
                $prestamoRealizado = $biblioteca->prestarLibro($idLibro, $usuarioDemo);
                if ($prestamoRealizado) {
                    $mensaje = "Préstamo realizado correctamente para el libro ID {$idLibro}.";
                } else {
                    $mensaje = "No se pudo realizar el préstamo. El libro no existe o no está disponible.";
                    $mensajeTipo = 'danger';
                }
            }
            break;
    }
}

// Listado siempre disponible
$libros = $biblioteca->listarLibros();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Biblioteca OOP</title>
    <!-- Bootstrap 5 via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="?action=list">Biblioteca OOP</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?= $action === 'list' ? 'active' : '' ?>" href="?action=list">Libros</a></li>
                <li class="nav-item"><a class="nav-link <?= $action === 'add_book' ? 'active' : '' ?>" href="?action=add_book">Agregar libro</a></li>
                <li class="nav-item"><a class="nav-link <?= $action === 'edit_book' ? 'active' : '' ?>" href="?action=edit_book">Editar libro</a></li>
                <li class="nav-item"><a class="nav-link <?= $action === 'delete_book' ? 'active' : '' ?>" href="?action=delete_book">Eliminar libro</a></li>
                <li class="nav-item"><a class="nav-link <?= $action === 'search' ? 'active' : '' ?>" href="?action=search">Buscar</a></li>
                <li class="nav-item"><a class="nav-link <?= $action === 'loan_book' ? 'active' : '' ?>" href="?action=loan_book">Préstamo</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <h1 class="mb-4">Sistema de Gestión de Biblioteca (POO)</h1>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $mensajeTipo ?>"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <!-- Sección: listado -->
    <div class="card mb-4">
        <div class="card-header">
            <strong>Libros en el sistema</strong>
        </div>
        <div class="card-body">
            <?php if (empty($libros)): ?>
                <p class="text-muted">No hay libros registrados.</p>
            <?php else: ?>
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Categoría</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($libros as $libro): ?>
                        <tr>
                            <td><?= $libro->getId(); ?></td>
                            <td><?= htmlspecialchars($libro->getTitulo()); ?></td>
                            <td><?= htmlspecialchars($libro->getAutor()->getNombre()); ?></td>
                            <td><?= htmlspecialchars($libro->getCategoria()->getNombre()); ?></td>
                            <td>
                                <span class="badge bg-<?= $libro->estaDisponible() ? 'success' : 'warning' ?>">
                                    <?= $libro->estaDisponible() ? 'Disponible' : 'Prestado'; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="text-muted mb-0">Ejemplo inicial: "Cien años de soledad" ya está registrado.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sección dinámica según acción -->
    <?php if ($action === 'add_book'): ?>
        <div class="card mb-4">
            <div class="card-header"><strong>Agregar libro</strong></div>
            <div class="card-body">
                <form method="post" action="?action=add_book">
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Autor</label>
                        <input type="text" name="autor_nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nacionalidad del autor (opcional)</label>
                        <input type="text" name="autor_nac" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <input type="text" name="categoria_nombre" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar libro</button>
                </form>
            </div>
        </div>

    <?php elseif ($action === 'edit_book'): ?>
        <div class="card mb-4">
            <div class="card-header"><strong>Editar libro</strong></div>
            <div class="card-body">
                <form method="post" action="?action=edit_book">
                    <div class="mb-3">
                        <label class="form-label">ID del libro</label>
                        <input type="number" name="id_libro" class="form-control" required>
                    </div>
                    <p class="text-muted">Deja en blanco los campos que no quieras modificar.</p>
                    <div class="mb-3">
                        <label class="form-label">Nuevo título</label>
                        <input type="text" name="nuevo_titulo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nuevo autor</label>
                        <input type="text" name="nuevo_autor" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nacionalidad del nuevo autor (opcional)</label>
                        <input type="text" name="nuevo_autor_nac" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva categoría</label>
                        <input type="text" name="nueva_categoria" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-warning">Actualizar libro</button>
                </form>
            </div>
        </div>

    <?php elseif ($action === 'delete_book'): ?>
        <div class="card mb-4">
            <div class="card-header"><strong>Eliminar libro</strong></div>
            <div class="card-body">
                <form method="post" action="?action=delete_book">
                    <div class="mb-3">
                        <label class="form-label">ID del libro</label>
                        <input type="number" name="id_libro" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>

    <?php elseif ($action === 'search'): ?>
        <div class="card mb-4">
            <div class="card-header"><strong>Buscar libros</strong></div>
            <div class="card-body">
                <form method="post" action="?action=search" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Buscar por</label>
                        <select name="tipo_busqueda" class="form-select">
                            <option value="titulo">Título</option>
                            <option value="autor">Autor</option>
                            <option value="categoria">Categoría</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Término</label>
                        <input type="text" name="termino" class="form-control" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    </div>
                </form>

                <?php if (!empty($resultadosBusqueda)): ?>
                    <hr>
                    <h5>Resultados</h5>
                    <ul class="list-group">
                        <?php foreach ($resultadosBusqueda as $libro): ?>
                            <li class="list-group-item">
                                <strong><?= htmlspecialchars($libro->getTitulo()); ?></strong> —
                                Autor: <?= htmlspecialchars($libro->getAutor()->getNombre()); ?> |
                                Categoría: <?= htmlspecialchars($libro->getCategoria()->getNombre()); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($resultadosBusqueda)): ?>
                    <hr>
                    <p class="text-muted mb-0">No se encontraron resultados.</p>
                <?php endif; ?>
            </div>
        </div>

    <?php elseif ($action === 'loan_book'): ?>
        <div class="card mb-4">
            <div class="card-header"><strong>Registrar préstamo de libro</strong></div>
            <div class="card-body">
                <p class="text-muted">El usuario de ejemplo es: <strong><?= htmlspecialchars($usuarioDemo->getNombre()); ?></strong> (ID 1)</p>
                <form method="post" action="?action=loan_book">
                    <div class="mb-3">
                        <label class="form-label">ID del libro a prestar</label>
                        <input type="number" name="id_libro" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Prestar libro</button>
                </form>

                <?php if ($prestamoRealizado): ?>
                    <hr>
                    <p>Se prestó el libro
                        <strong><?= htmlspecialchars($prestamoRealizado->getLibro()->getTitulo()); ?></strong>
                        al usuario <strong><?= htmlspecialchars($prestamoRealizado->getUsuario()->getNombre()); ?></strong>
                        el día <?= $prestamoRealizado->getFechaPrestamo()->format('Y-m-d H:i'); ?>.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
