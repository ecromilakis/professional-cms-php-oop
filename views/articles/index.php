<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Articulos</h1>
        <p class="text-muted">Gestiona el contenido del portafolio.</p>
    </div>
    <a class="btn btn-primary" href="index.php?page=articles_create">Nuevo articulo</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>Titulo</th><th>Categoria</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?php echo e($article['title']); ?></td>
                        <td><?php echo e($article['category_name'] ?? 'Sin categoria'); ?></td>
                        <td><?php echo e($article['status']); ?></td>
                        <td><?php echo e(formatDate($article['created_at'])); ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-secondary" href="index.php?page=articles_edit&id=<?php echo e((string)$article['id']); ?>">Editar</a>
                            <form class="d-inline" method="post" action="index.php?page=articles_delete&id=<?php echo e((string)$article['id']); ?>" onsubmit="return confirm('Eliminar este articulo?');">
                                <?php echo csrfField(); ?>
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($articles)): ?><tr><td colspan="5" class="text-center text-muted py-4">No hay articulos registrados.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
