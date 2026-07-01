<?php
$isEdit = isset($article) && $article;
$title = $isEdit ? 'Editar articulo' : 'Nuevo articulo';
$action = $isEdit ? 'index.php?page=articles_update&id=' . e((string)$article['id']) : 'index.php?page=articles_store';
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1"><?php echo e($title); ?></h1><p class="text-muted">Administra titulo, contenido, categoria, estado e imagen destacada.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?page=articles">Volver</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<form method="post" action="<?php echo $action; ?>" enctype="multipart/form-data" class="card shadow-sm">
    <div class="card-body">
        <?php echo csrfField(); ?>
        <input type="hidden" name="existing_image" value="<?php echo e($article['image'] ?? ''); ?>">
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Titulo</label><input class="form-control" name="title" value="<?php echo e(old('title', $article ?? [])); ?>" required></div>
            <div class="col-md-4"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?php echo e(old('slug', $article ?? [])); ?>" placeholder="se-genera-si-se-deja-vacio"></div>
            <div class="col-md-6">
                <label class="form-label">Categoria</label>
                <select class="form-select" name="category_id" required>
                    <option value="">Selecciona una categoria</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo e((string)$category['id']); ?>" <?php echo (string)old('category_id', $article ?? []) === (string)$category['id'] ? 'selected' : ''; ?>><?php echo e($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select class="form-select" name="status">
                    <?php foreach (['draft' => 'Borrador', 'published' => 'Publicado', 'archived' => 'Archivado'] as $value => $label): ?>
                        <option value="<?php echo e($value); ?>" <?php echo old('status', $article ?? ['status' => 'draft']) === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12"><label class="form-label">Contenido</label><textarea class="form-control" name="content" rows="10" required><?php echo e(old('content', $article ?? [])); ?></textarea></div>
            <div class="col-md-8">
                <label class="form-label">Imagen destacada</label>
                <input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                <?php if (!empty($article['image'])): ?><div class="form-text">Imagen actual: <?php echo e($article['image']); ?></div><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white text-end"><button class="btn btn-primary">Guardar</button></div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
