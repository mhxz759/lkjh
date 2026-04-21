<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= e($settings['shop_name'] ?? 'BarberPro') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/main.css') ?>">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <div class="auth-logo-icon">✂</div>
                <h1 class="auth-logo-name"><?= e($settings['shop_name'] ?? 'BarberPro') ?></h1>
                <p class="auth-logo-sub">Painel de Gestão</p>
            </div>

            <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= e($flash['message']) ?>
            </div>
            <?php endif; ?>

            <form action="<?= url('login') ?>" method="POST" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="seu@email.com" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Senha</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Entrar</button>
            </form>

            <div class="auth-hint">
                <a href="<?= url('') ?>">← Voltar ao site</a>
            </div>
        </div>
        <div class="auth-bg-text"><?= e($settings['shop_name'] ?? 'BarberPro') ?></div>
    </div>
    <script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
