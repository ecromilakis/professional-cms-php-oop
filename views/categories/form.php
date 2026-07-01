<?php
$isEdit = isset($category) && $category;
$title = $isEdit ? 'Editar categoria' : 'Nueva categoria';
$action = $isEdit ? 'index.php?page=categories_update&id=' . e((string)$category['id']) : 'index.php?page=categories_store';
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1"><?php echo e($title); ?></h1><p class="text-muted">Define una taxonomia clara para el contenido.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?page=categories">Volver</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<form method="post" action="<?php echo $action; ?>" class="card shadow-sm">
    <div class="card-body row g-3">
        <?php echo csrfField(); ?>
        <div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="name" value="<?php echo e(old('name', $category ?? [])); ?>" required></div>
        <div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?php echo e(old('slug', $category ?? [])); ?>" placeholder="se-genera-si-se-deja-vacio"></div>
    </div>
    <div class="card-footer bg-white text-end"><button class="btn btn-primary">Guardar</button></div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
