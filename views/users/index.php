<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1">Usuarios</h1><p class="text-muted">Administra accesos y roles del panel.</p></div>
    <a class="btn btn-primary" href="index.php?page=users_create">Nuevo usuario</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-striped mb-0">
        <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Creado</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($users as $userRecord): ?>
                <tr>
                    <td><?php echo e($userRecord['name']); ?></td>
                    <td><?php echo e($userRecord['email']); ?></td>
                    <td><?php echo e($userRecord['role_name']); ?></td>
                    <td><?php echo e(formatDate($userRecord['created_at'])); ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-secondary" href="index.php?page=users_edit&id=<?php echo e((string)$userRecord['id']); ?>">Editar</a>
                        <form class="d-inline" method="post" action="index.php?page=users_delete&id=<?php echo e((string)$userRecord['id']); ?>" onsubmit="return confirm('Eliminar este usuario?');">
                            <?php echo csrfField(); ?><button class="btn btn-sm btn-outline-danger" <?php echo (int)$userRecord['id'] === (int)$user['id'] ? 'disabled' : ''; ?>>Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?><tr><td colspan="5" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
