<?php $pageTitle = 'Agendamentos'; $activeNav = 'appointments'; ob_start(); ?>
<div class="filters-bar">
    <form method="GET" class="filters-form">
        <select name="barber" class="form-control form-control-sm">
            <option value="">Todos os Barbeiros</option>
            <?php foreach ($barbers as $b): ?>
            <option value="<?= $b['id'] ?>" <?= ($_GET['barber'] ?? '') == $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" class="form-control form-control-sm" value="<?= e($_GET['date'] ?? '') ?>">
        <select name="status" class="form-control form-control-sm">
            <option value="">Todos os Status</option>
            <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pendente</option>
            <option value="confirmed" <?= ($_GET['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Confirmado</option>
            <option value="completed" <?= ($_GET['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Concluído</option>
            <option value="cancelled" <?= ($_GET['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
        <a href="<?= url('admin/appointments') ?>" class="btn btn-outline btn-sm">Limpar</a>
    </form>
</div>

<div class="card">
    <div class="card-body p0">
        <?php if (empty($appointments)): ?>
        <div class="empty-state">Nenhum agendamento encontrado.</div>
        <?php else: ?>
        <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Data/Hora</th><th>Cliente</th><th>Barbeiro</th><th>Serviço</th><th>Valor</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($appointments as $a): 
                $sl = statusLabel($a['status']);
            ?>
            <tr>
                <td><strong><?= formatDate($a['appointment_date']) ?></strong><br><small><?= formatTime($a['appointment_time']) ?></small></td>
                <td><?= e($a['client_name']) ?><br><small><?= e($a['client_phone']) ?></small></td>
                <td><?= e($a['barber_name']) ?></td>
                <td><?= e($a['service_name']) ?></td>
                <td><?= formatPrice($a['price']) ?></td>
                <td><span class="badge <?= $sl['class'] ?>"><?= $sl['label'] ?></span></td>
                <td>
                    <form action="<?= url('admin/appointments/' . $a['id'] . '/status') ?>" method="POST" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
                        <select name="status" class="form-control form-control-sm inline-select" onchange="this.form.submit()">
                            <option value="pending" <?= $a['status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
                            <option value="confirmed" <?= $a['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmado</option>
                            <option value="completed" <?= $a['status'] === 'completed' ? 'selected' : '' ?>>Concluído</option>
                            <option value="cancelled" <?= $a['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
                        </select>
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
