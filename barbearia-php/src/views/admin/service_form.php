<?php 
$isEdit = isset($service);
$pageTitle = $isEdit ? 'Editar Serviço' : 'Novo Serviço'; 
$activeNav = 'services'; 
ob_start(); 
?>
<div class="page-actions">
    <a href="<?= url('admin/services') ?>" class="btn btn-outline">← Voltar</a>
</div>
<div class="card card-form">
    <div class="card-header">
        <h2 class="card-title"><?= $isEdit ? 'Editar Serviço' : 'Novo Serviço' ?></h2>
    </div>
    <div class="card-body">
        <form action="<?= $isEdit ? url('admin/services/' . $service['id'] . '/update') : url('admin/services') ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nome *</label>
                    <input type="text" name="name" class="form-control" value="<?= e($service['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Duração (minutos)</label>
                    <input type="number" name="duration" class="form-control" value="<?= e($service['duration'] ?? 30) ?>" min="5" step="5">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Preço Padrão (R$)</label>
                    <input type="number" name="price" class="form-control" value="<?= e($service['price'] ?? '') ?>" step="0.01" min="0">
                </div>
                <?php if ($isEdit): ?>
                <div class="form-group">
                    <label class="form-check" style="margin-top:28px">
                        <input type="checkbox" name="active" value="1" <?= ($service['active'] ?? 1) ? 'checked' : '' ?>>
                        <span>Serviço ativo</span>
                    </label>
                </div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label">Descrição</label>
                <textarea name="description" class="form-control" rows="3"><?= e($service['description'] ?? '') ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="<?= url('admin/services') ?>" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/admin.php'; ?>
