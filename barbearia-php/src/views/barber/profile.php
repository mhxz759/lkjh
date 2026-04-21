<?php $pageTitle = 'Meu Perfil'; $activeNav = 'profile'; ob_start(); ?>
<div class="card card-form">
    <div class="card-header">
        <h2 class="card-title">Meu Perfil</h2>
    </div>
    <div class="card-body">
        <form action="<?= url('barber/profile') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">

            <div class="profile-photo-wrap">
                <?php if ($barber['photo']): ?>
                <img src="<?= url($barber['photo']) ?>" class="profile-photo" alt="">
                <?php else: ?>
                <div class="profile-photo-placeholder"><?= strtoupper(substr($barber['name'], 0, 1)) ?></div>
                <?php endif; ?>
                <div class="profile-photo-info">
                    <strong><?= e($barber['name']) ?></strong>
                    <p><?= e($barber['email']) ?></p>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nova Foto</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label">Bio / Especialidades</label>
                <textarea name="bio" class="form-control" rows="4"><?= e($barber['bio'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Nova Senha (deixe em branco para manter)</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
            </div>

            <?php if (!empty($services)): ?>
            <div class="form-group">
                <label class="form-label">Meus Serviços e Preços</label>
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
                            <input type="number" name="custom_price[<?= $svc['id'] ?>]" class="form-control form-control-sm" placeholder="Meu preço (R$)" value="<?= e($customPrice) ?>" step="0.01" min="0">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/barber.php'; ?>
