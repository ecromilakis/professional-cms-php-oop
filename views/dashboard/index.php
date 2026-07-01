<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-muted">Resumen general del contenido del portafolio.</p>
    </div>
</div>
<?php if ($flash): ?>
    <div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
<?php endif; ?>
<div class="row g-4">
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><h5 class="card-title">Articulos</h5><p class="display-6 mb-0"><?php echo e((string)$stats['articles']); ?></p></div></div></div>
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><h5 class="card-title">Comentarios</h5><p class="display-6 mb-0"><?php echo e((string)$stats['comments']); ?></p></div></div></div>
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><h5 class="card-title">Categorias</h5><p class="display-6 mb-0"><?php echo e((string)$stats['categories']); ?></p></div></div></div>
    <div class="col-md-6 col-xl-3"><div class="card border-0 shadow-sm"><div class="card-body"><h5 class="card-title">Usuarios</h5><p class="display-6 mb-0"><?php echo e((string)$stats['users']); ?></p></div></div></div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
