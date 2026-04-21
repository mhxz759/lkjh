<?php $pageTitle = 'Serviços'; $activeNav = 'services'; ob_start(); ?>
<div class="page-actions">
    <a href="<?= url('admin/services/create') ?>" class="btn btn-primary">+ Novo Serviço</a>
</div>

<div class="card">
    <div class="card-body p0">
        <?php if (empty($services)): ?>
        <div class="empty-state">Nenhum serviço cadastrado.</div>
        <?php else: ?>
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Serviço</th><th>Descrição</th><th>Preço</th><th>Duração</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($services as $s): ?>
            <tr>
                <td><strong><?= e($s['name']) ?></strong></td>
                <td><?= e($s['description']) ?></td>
                <td><?= formatPrice($s['price']) ?></td>
                <td><?= $s['duration'] ?> min</td>
                <td><span class="badge <?= $s['active'] ? 'badge-confirmed' : 'badge-cancelled' ?>"><?= $s['active'] ? 'Ativo' : 'Inativo' ?></span></td>
                <td>
                    <a href="<?= url('admin/services/' . $s['id'] . '/edit') ?>" class="btn-sm btn-outline">Editar</a>
                    <form action="<?= url('admin/services/' . $s['id'] . '/delete') ?>" method="POST" style="display:inline" onsubmit="return confirm('Remover?')">
                        <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
                        <button type="submit" class="btn-sm btn-danger">Remover</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/admin.php'; ?>
