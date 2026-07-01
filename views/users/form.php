<?php
$isEdit = isset($userRecord) && $userRecord;
$title = $isEdit ? 'Editar usuario' : 'Nuevo usuario';
$action = $isEdit ? 'index.php?page=users_update&id=' . e((string)$userRecord['id']) : 'index.php?page=users_store';
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1"><?php echo e($title); ?></h1><p class="text-muted">Gestiona credenciales y permisos base.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?page=users">Volver</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<form method="post" action="<?php echo $action; ?>" class="card shadow-sm">
    <div class="card-body row g-3">
        <?php echo csrfField(); ?>
        <div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="name" value="<?php echo e(old('name', $userRecord ?? [])); ?>" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?php echo e(old('email', $userRecord ?? [])); ?>" required></div>
        <div class="col-md-6">
            <label class="form-label">Rol</label>
            <select class="form-select" name="role_id" required>
                <option value="">Selecciona un rol</option>
                <?php foreach ($roles as $role): ?>
                    <option value="<?php echo e((string)$role['id']); ?>" <?php echo (string)old('role_id', $userRecord ?? []) === (string)$role['id'] ? 'selected' : ''; ?>><?php echo e($role['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Contrasena <?php echo $isEdit ? '(opcional)' : ''; ?></label><input type="password" class="form-control" name="password" <?php echo $isEdit ? '' : 'required'; ?> minlength="8"></div>
    </div>
    <div class="card-footer bg-white text-end"><button class="btn btn-primary">Guardar</button></div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
