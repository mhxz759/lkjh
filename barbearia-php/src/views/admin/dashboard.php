<?php $pageTitle = 'Dashboard'; $activeNav = 'dashboard'; ob_start(); ?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue">✂</div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalBarbers ?></div>
            <div class="stat-label">Barbeiros Ativos</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-gold">◷</div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalToday ?></div>
            <div class="stat-label">Agendamentos Hoje</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green">◈</div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalMonth ?></div>
            <div class="stat-label">Agendamentos no Mês</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-purple">$</div>
        <div class="stat-info">
            <div class="stat-value"><?= formatPrice($revenueMonth) ?></div>
            <div class="stat-label">Receita do Mês</div>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Próximos Agendamentos</h2>
            <a href="<?= url('admin/appointments') ?>" class="card-link">Ver todos</a>
        </div>
        <div class="card-body p0">
            <?php if (empty($upcomingAppointments)): ?>
            <div class="empty-state">Nenhum agendamento futuro.</div>
            <?php else: ?>
            <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Data/Hora</th><th>Cliente</th><th>Barbeiro</th><th>Serviço</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($upcomingAppointments as $a): 
                    $sl = statusLabel($a['status']);
                ?>
                <tr>
                    <td><strong><?= formatDate($a['appointment_date']) ?></strong><br><small><?= formatTime($a['appointment_time']) ?></small></td>
                    <td><?= e($a['client_name']) ?><br><small><?= e($a['client_phone']) ?></small></td>
                    <td><?= e($a['barber_name']) ?></td>
                    <td><?= e($a['service_name']) ?><br><small><?= formatPrice($a['price']) ?></small></td>
                    <td><span class="badge <?= $sl['class'] ?>"><?= $sl['label'] ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Desempenho dos Barbeiros</h2>
            <span class="card-sub">Este mês</span>
        </div>
        <div class="card-body">
            <?php foreach ($barberStats as $bs): ?>
            <div class="barber-stat-row">
                <div class="barber-stat-avatar"><?= strtoupper(substr($bs['name'], 0, 1)) ?></div>
                <div class="barber-stat-info">
                    <div class="barber-stat-name"><?= e($bs['name']) ?></div>
                    <div class="barber-stat-sub"><?= $bs['total'] ?> atendimentos</div>
                </div>
                <div class="barber-stat-rev"><?= formatPrice($bs['revenue']) ?></div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($barberStats)): ?>
            <div class="empty-state">Nenhum dado disponível.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/admin.php'; ?>
