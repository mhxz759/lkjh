<?php $pageTitle = 'Dashboard'; $activeNav = 'dashboard'; ob_start(); ?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-gold">◷</div>
        <div class="stat-info">
            <div class="stat-value"><?= count($todayAppointments) ?></div>
            <div class="stat-label">Agendamentos Hoje</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue">◈</div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalMonthCount ?></div>
            <div class="stat-label">Total no Mês</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green">$</div>
        <div class="stat-info">
            <div class="stat-value"><?= formatPrice($revenueMonthTotal) ?></div>
            <div class="stat-label">Receita do Mês</div>
        </div>
    </div>
    <?php if ($unreadNotifications > 0): ?>
    <div class="stat-card stat-card-notif" onclick="window.location='<?= url('barber/notifications') ?>'">
        <div class="stat-icon stat-icon-red">🔔</div>
        <div class="stat-info">
            <div class="stat-value"><?= $unreadNotifications ?></div>
            <div class="stat-label">Novas Notificações</div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Agenda de Hoje — <?= date('d/m/Y') ?></h2>
        <a href="<?= url('barber/appointments') ?>" class="card-link">Ver todos</a>
    </div>
    <div class="card-body p0">
        <?php if (empty($todayAppointments)): ?>
        <div class="empty-state">Nenhum agendamento para hoje.</div>
        <?php else: ?>
        <div class="today-schedule">
            <?php foreach ($todayAppointments as $a): 
                $sl = statusLabel($a['status']);
            ?>
            <div class="schedule-item <?= $a['status'] ?>">
                <div class="sched-time"><?= formatTime($a['appointment_time']) ?></div>
                <div class="sched-info">
                    <div class="sched-client"><?= e($a['client_name']) ?></div>
                    <div class="sched-detail"><?= e($a['service_name']) ?> • <?= e($a['client_phone']) ?></div>
                </div>
                <div class="sched-right">
                    <div class="sched-price"><?= formatPrice($a['price']) ?></div>
                    <span class="badge <?= $sl['class'] ?>"><?= $sl['label'] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/barber.php'; ?>
