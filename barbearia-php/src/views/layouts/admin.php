<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> | <?= e($settings['shop_name'] ?? 'BarberPro') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/main.css') ?>">
    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body class="admin-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">✂</span>
            <span class="brand-name"><?= e($settings['shop_name'] ?? 'BarberPro') ?></span>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('admin/dashboard') ?>" class="nav-item <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                <span class="nav-icon">⊡</span> Dashboard
            </a>
            <a href="<?= url('admin/barbers') ?>" class="nav-item <?= ($activeNav ?? '') === 'barbers' ? 'active' : '' ?>">
                <span class="nav-icon">✂</span> Barbeiros
            </a>
            <a href="<?= url('admin/services') ?>" class="nav-item <?= ($activeNav ?? '') === 'services' ? 'active' : '' ?>">
                <span class="nav-icon">◈</span> Serviços
            </a>
            <a href="<?= url('admin/appointments') ?>" class="nav-item <?= ($activeNav ?? '') === 'appointments' ? 'active' : '' ?>">
                <span class="nav-icon">◷</span> Agendamentos
            </a>
            <a href="<?= url('admin/settings') ?>" class="nav-item <?= ($activeNav ?? '') === 'settings' ? 'active' : '' ?>">
                <span class="nav-icon">⚙</span> Configurações
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?></div>
                <div>
                    <div class="user-name"><?= e($_SESSION['user_name'] ?? '') ?></div>
                    <div class="user-role">Administrador</div>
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
                <a href="<?= url('') ?>" class="btn-outline-sm" target="_blank">Ver Site</a>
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
    <?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
