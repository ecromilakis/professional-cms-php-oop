<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Categorias</h1><p class="text-muted">Organiza los articulos del CMS.</p></div>
    <a class="btn btn-primary" href="index.php?page=categories_create">Nueva categoria</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-striped mb-0">
        <thead><tr><th>Nombre</th><th>Slug</th><th>Creada</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?php echo e($category['name']); ?></td>
                    <td><?php echo e($category['slug']); ?></td>
                    <td><?php echo e(formatDate($category['created_at'])); ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php?page=categories_edit&id=<?php echo e((string)$category['id']); ?>">Editar</a>
                        <form class="d-inline" method="post" action="index.php?page=categories_delete&id=<?php echo e((string)$category['id']); ?>" onsubmit="return confirm('Eliminar esta categoria?');">
                            <?php echo csrfField(); ?><button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?><tr><td colspan="4" class="text-center text-muted py-4">No hay categorias registradas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
