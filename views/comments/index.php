<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Comentarios</h1><p class="text-muted">Modera la conversacion asociada a los articulos.</p></div>
    <a class="btn btn-primary" href="index.php?page=comments_create">Nuevo comentario</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-striped mb-0">
        <thead><tr><th>Articulo</th><th>Autor</th><th>Email</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($comments as $comment): ?>
                <tr>
                    <td><?php echo e($comment['article_title'] ?? 'Articulo eliminado'); ?></td>
                    <td><?php echo e($comment['author_name']); ?></td>
                    <td><?php echo e($comment['author_email']); ?></td>
                    <td><?php echo e($comment['status']); ?></td>
                    <td><?php echo e(formatDate($comment['created_at'])); ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php?page=comments_edit&id=<?php echo e((string)$comment['id']); ?>">Editar</a>
                        <form class="d-inline" method="post" action="index.php?page=comments_delete&id=<?php echo e((string)$comment['id']); ?>" onsubmit="return confirm('Eliminar este comentario?');">
                            <?php echo csrfField(); ?><button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($comments)): ?><tr><td colspan="6" class="text-center text-muted py-4">No hay comentarios registrados.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
