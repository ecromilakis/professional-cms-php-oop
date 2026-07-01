<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(APP_NAME); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>

<body>
    <?php if (isset($user) && $user): ?>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php?page=dashboard"><?php echo e(APP_NAME); ?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=articles">Articulos</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=categories">Categorias</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=comments">Comentarios</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=users">Usuarios</a></li>
                    </ul>
                    <span class="navbar-text me-3">Hola, <?php echo e($user['name']); ?></span>
                    <a class="btn btn-outline-light btn-sm" href="index.php?page=logout">Cerrar sesion</a>
                </div>
            </div>
        </nav>
    <?php endif; ?>
    <main class="container py-4">
