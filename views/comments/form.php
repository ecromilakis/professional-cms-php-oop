<?php
$isEdit = isset($comment) && $comment;
$title = $isEdit ? 'Editar comentario' : 'Nuevo comentario';
$action = $isEdit ? 'index.php?page=comments_update&id=' . e((string)$comment['id']) : 'index.php?page=comments_store';
include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h3 mb-1"><?php echo e($title); ?></h1><p class="text-muted">Relaciona cada comentario con su articulo correspondiente.</p></div>
    <a class="btn btn-outline-secondary" href="index.php?page=comments">Volver</a>
</div>
<?php if ($flash): ?><div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div><?php endif; ?>
<form method="post" action="<?php echo $action; ?>" class="card shadow-sm">
    <div class="card-body row g-3">
        <?php echo csrfField(); ?>
        <div class="col-md-6">
            <label class="form-label">Articulo</label>
            <select class="form-select" name="article_id" required>
                <option value="">Selecciona un articulo</option>
                <?php foreach ($articles as $article): ?>
                    <option value="<?php echo e((string)$article['id']); ?>" <?php echo (string)old('article_id', $comment ?? []) === (string)$article['id'] ? 'selected' : ''; ?>><?php echo e($article['title']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select class="form-select" name="status">
                <?php foreach (['pending' => 'Pendiente', 'approved' => 'Aprobado', 'rejected' => 'Rechazado'] as $value => $label): ?>
                    <option value="<?php echo e($value); ?>" <?php echo old('status', $comment ?? ['status' => 'pending']) === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Autor</label><input class="form-control" name="author_name" value="<?php echo e(old('author_name', $comment ?? [])); ?>" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="author_email" value="<?php echo e(old('author_email', $comment ?? [])); ?>" required></div>
        <div class="col-12"><label class="form-label">Contenido</label><textarea class="form-control" name="content" rows="6" required><?php echo e(old('content', $comment ?? [])); ?></textarea></div>
    </div>
    <div class="card-footer bg-white text-end"><button class="btn btn-primary">Guardar</button></div>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
