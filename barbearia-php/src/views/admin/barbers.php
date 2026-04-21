<?php $pageTitle = 'Barbeiros'; $activeNav = 'barbers'; ob_start(); ?>
<div class="page-actions">
    <a href="<?= url('admin/barbers/create') ?>" class="btn btn-primary">+ Novo Barbeiro</a>
</div>

<div class="card">
    <div class="card-body p0">
        <?php if (empty($barbers)): ?>
        <div class="empty-state">Nenhum barbeiro cadastrado. <a href="<?= url('admin/barbers/create') ?>">Criar agora</a></div>
        <?php else: ?>
        <div class="barbers-admin-grid">
            <?php foreach ($barbers as $b): ?>
            <div class="barber-admin-card <?= !$b['active'] ? 'inactive' : '' ?>">
                <div class="bac-photo-wrap">
                    <?php if ($b['photo']): ?>
                    <img src="<?= url($b['photo']) ?>" class="bac-photo" alt="">
                    <?php else: ?>
                    <div class="bac-photo-placeholder"><?= strtoupper(substr($b['name'], 0, 1)) ?></div>
                    <?php endif; ?>
                    <div class="bac-status <?= $b['active'] ? 'active' : 'inactive' ?>"></div>
                </div>
                <div class="bac-info">
                    <h3 class="bac-name"><?= e($b['name']) ?></h3>
                    <p class="bac-email"><?= e($b['email']) ?></p>
                    <?php if ($b['bio']): ?><p class="bac-bio"><?= e(substr($b['bio'], 0, 80)) ?>...</p><?php endif; ?>
                    <span class="badge <?= $b['active'] ? 'badge-confirmed' : 'badge-cancelled' ?>"><?= $b['active'] ? 'Ativo' : 'Inativo' ?></span>
                </div>
                <div class="bac-actions">
                    <a href="<?= url('admin/barbers/' . $b['id'] . '/edit') ?>" class="btn-sm btn-outline">Editar</a>
                    <form action="<?= url('admin/barbers/' . $b['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Remover este barbeiro?')">
                        <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
                        <button type="submit" class="btn-sm btn-danger">Remover</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/admin.php'; ?>
