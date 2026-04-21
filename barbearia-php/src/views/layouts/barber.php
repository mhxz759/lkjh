<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Barbeiro') ?> | <?= e($settings['shop_name'] ?? 'BarberPro') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/main.css') ?>">
    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body class="admin-layout barber-theme">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">✂</span>
            <span class="brand-name"><?= e($settings['shop_name'] ?? 'BarberPro') ?></span>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('barber/dashboard') ?>" class="nav-item <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                <span class="nav-icon">⊡</span> Dashboard
            </a>
            <a href="<?= url('barber/appointments') ?>" class="nav-item <?= ($activeNav ?? '') === 'appointments' ? 'active' : '' ?>">
                <span class="nav-icon">◷</span> Meus Agendamentos
            </a>
            <a href="<?= url('barber/services') ?>" class="nav-item <?= ($activeNav ?? '') === 'services' ? 'active' : '' ?>">
                <span class="nav-icon">💈</span> Meus Serviços e Preços
            </a>
            <a href="<?= url('barber/notifications') ?>" class="nav-item <?= ($activeNav ?? '') === 'notifications' ? 'active' : '' ?>">
                <span class="nav-icon">🔔</span> Notificações
                <?php if (!empty($unreadNotifications) && $unreadNotifications > 0): ?>
                <span class="badge-count" id="notifBadge"><?= $unreadNotifications ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= url('barber/profile') ?>" class="nav-item <?= ($activeNav ?? '') === 'profile' ? 'active' : '' ?>">
                <span class="nav-icon">◉</span> Meu Perfil
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'B', 0, 1)) ?></div>
                <div>
                    <div class="user-name"><?= e($_SESSION['user_name'] ?? '') ?></div>
                    <div class="user-role">Barbeiro</div>
                </div>
            </div>
            <a href="<?= url('logout') ?>" class="logout-btn">Sair</a>
        </div>
    </aside>
    <div class="main-wrapper">
        <header class="top-bar">
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
            <h1 class="page-title"><?= e($pageTitle ?? '') ?></h1>
            <div class="top-bar-right">
                <div class="notif-bell" onclick="window.location='<?= url('barber/notifications') ?>'">
                    🔔
                    <span class="notif-badge" id="notifBadgeTop" style="display:none">0</span>
                </div>
            </div>
        </header>
        <main class="main-content">
            <?php
            $flash = getFlash();
            if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>" id="alertMsg">
                <?= e($flash['message']) ?>
                <button onclick="this.parentElement.remove()" class="alert-close">×</button>
            </div>
            <?php endif; ?>
            <?= $content ?>
        </main>
    </div>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <script src="<?= url('assets/js/main.js') ?>"></script>
    <script>
    // Real-time notifications polling
    function checkNotifications() {
        fetch('<?= url('barber/notifications/json') ?>')
            .then(r => r.json())
            .then(data => {
                const badge = document.getElementById('notifBadgeTop');
                if (badge) {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }
                if (data.count > 0 && window._lastNotifCount !== undefined && data.count > window._lastNotifCount) {
                    showNotifToast(data.notifications[0]);
                }
                window._lastNotifCount = data.count;
            });
    }
    window._lastNotifCount = undefined;
    checkNotifications();
    setInterval(checkNotifications, 15000);

    function showNotifToast(notif) {
        const toast = document.createElement('div');
        toast.className = 'notif-toast';
        toast.innerHTML = '<strong>Novo Agendamento!</strong><br>' + notif.client_name + ' - ' + notif.service_name;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => { toast.classList.remove('show'); setTimeout(() => toast.remove(), 400); }, 5000);
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('Novo Agendamento!', { body: notif.client_name + ' - ' + notif.service_name });
        }
    }
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
    </script>
    <?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
