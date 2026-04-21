<?php $pageTitle = 'Notificações'; $activeNav = 'notifications'; ob_start(); ?>
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Notificações</h2>
    </div>
    <div class="card-body p0">
        <?php if (empty($notifications)): ?>
        <div class="empty-state">Nenhuma notificação.</div>
        <?php else: ?>
        <div class="notifications-list">
            <?php foreach ($notifications as $n): ?>
            <div class="notif-item <?= $n['read_at'] ? 'read' : 'unread' ?>">
                <div class="notif-icon">🔔</div>
                <div class="notif-content">
                    <div class="notif-msg"><?= e($n['message']) ?></div>
                    <div class="notif-meta">
                        <?= e($n['client_name']) ?> • <?= e($n['client_phone']) ?> • <?= formatPrice($n['price']) ?>
                    </div>
                    <div class="notif-time"><?= $n['created_at'] ?></div>
                </div>
                <?php if (!$n['read_at']): ?>
                <div class="notif-dot"></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/barber.php'; ?>
