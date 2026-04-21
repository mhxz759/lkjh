<?php $pageTitle = 'Meus Agendamentos'; $activeNav = 'appointments'; ob_start(); ?>
<div class="filters-bar">
    <form method="GET" class="filters-form">
        <input type="date" name="date" class="form-control form-control-sm" value="<?= e($_GET['date'] ?? '') ?>">
        <select name="status" class="form-control form-control-sm">
            <option value="">Todos</option>
            <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pendente</option>
            <option value="confirmed" <?= ($_GET['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Confirmado</option>
            <option value="completed" <?= ($_GET['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Concluído</option>
            <option value="cancelled" <?= ($_GET['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
        <a href="<?= url('barber/appointments') ?>" class="btn btn-outline btn-sm">Limpar</a>
    </form>
</div>

<div class="card">
    <div class="card-body p0">
        <?php if (empty($appointments)): ?>
        <div class="empty-state">Nenhum agendamento encontrado.</div>
        <?php else: ?>
        <div class="appointments-list">
            <?php foreach ($appointments as $a): 
                $sl = statusLabel($a['status']);
            ?>
            <div class="appointment-item">
                <div class="appt-date-block">
                    <div class="appt-day"><?= date('d', strtotime($a['appointment_date'])) ?></div>
                    <div class="appt-month"><?= strtoupper(date('M', strtotime($a['appointment_date']))) ?></div>
                    <div class="appt-time"><?= formatTime($a['appointment_time']) ?></div>
                </div>
                <div class="appt-info">
                    <h3 class="appt-client"><?= e($a['client_name']) ?></h3>
                    <p class="appt-service"><?= e($a['service_name']) ?></p>
                    <p class="appt-phone">📱 <?= e($a['client_phone']) ?></p>
                </div>
                <div class="appt-right">
                    <div class="appt-price"><?= formatPrice($a['price']) ?></div>
                    <span class="badge <?= $sl['class'] ?>"><?= $sl['label'] ?></span>
                    <form action="<?= url('barber/appointments/' . $a['id'] . '/status') ?>" method="POST" class="mt-8">
                        <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
                        <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="pending" <?= $a['status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
                            <option value="confirmed" <?= $a['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmado</option>
                            <option value="completed" <?= $a['status'] === 'completed' ? 'selected' : '' ?>>Concluído</option>
                            <option value="cancelled" <?= $a['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelado</option>
                        </select>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/barber.php'; ?>
