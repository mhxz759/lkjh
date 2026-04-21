<?php 
$isEdit = isset($barber);
$pageTitle = $isEdit ? 'Editar Barbeiro' : 'Novo Barbeiro'; 
$activeNav = 'barbers'; 
ob_start(); 
?>
<div class="page-actions">
    <a href="<?= url('admin/barbers') ?>" class="btn btn-outline">← Voltar</a>
</div>

<div class="card card-form">
    <div class="card-header">
        <h2 class="card-title"><?= $isEdit ? 'Editar Barbeiro' : 'Novo Barbeiro' ?></h2>
    </div>
    <div class="card-body">
        <form action="<?= $isEdit ? url('admin/barbers/' . $barber['id'] . '/update') : url('admin/barbers') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nome *</label>
                    <input type="text" name="name" class="form-control" value="<?= e($barber['name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" value="<?= e($barber['email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Senha <?= $isEdit ? '(deixe em branco para manter)' : '*' ?></label>
                    <input type="password" name="password" class="form-control" <?= !$isEdit ? 'required' : '' ?> placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label class="form-label">Foto</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <?php if (!empty($barber['photo'])): ?>
                    <div class="photo-preview-wrap">
                        <img src="<?= url($barber['photo']) ?>" class="photo-preview" alt="">
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Bio / Descrição</label>
                <textarea name="bio" class="form-control" rows="3" placeholder="Especialidades, experiência..."><?= e($barber['bio'] ?? '') ?></textarea>
            </div>

            <?php if ($isEdit): ?>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="active" value="1" <?= ($barber['active'] ?? 1) ? 'checked' : '' ?>>
                    <span>Barbeiro ativo</span>
                </label>
            </div>
            <?php endif; ?>

            <?php if (!empty($services)): ?>
            <div class="form-group">
                <label class="form-label">Serviços Oferecidos</label>
                <p class="form-hint">Selecione os serviços e defina um preço personalizado (opcional).</p>
                <div class="services-assign-grid">
                    <?php foreach ($services as $svc): 
                        $isAssigned = isset($assignedServices[$svc['id']]);
                        $customPrice = $assignedServices[$svc['id']] ?? '';
                    ?>
                    <div class="service-assign-row">
                        <label class="form-check">
                            <input type="checkbox" name="services[]" value="<?= $svc['id'] ?>" <?= $isAssigned ? 'checked' : '' ?> class="svc-check" data-id="<?= $svc['id'] ?>">
                            <span><?= e($svc['name']) ?> — <?= formatPrice($svc['price']) ?> padrão</span>
                        </label>
                        <div class="custom-price-wrap <?= $isAssigned ? 'visible' : '' ?>" id="cp_<?= $svc['id'] ?>">
                            <input type="number" name="custom_price[<?= $svc['id'] ?>]" class="form-control form-control-sm" placeholder="Preço personalizado (R$)" value="<?= e($customPrice) ?>" step="0.01" min="0">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="<?= url('admin/barbers') ?>" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/admin.php'; ?>
