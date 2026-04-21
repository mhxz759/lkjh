<?php $pageTitle = 'Configurações'; $activeNav = 'settings'; ob_start(); ?>
<div class="card card-form">
    <div class="card-header">
        <h2 class="card-title">Configurações da Barbearia</h2>
    </div>
    <div class="card-body">
        <form action="<?= url('admin/settings') ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nome da Barbearia</label>
                    <input type="text" name="shop_name" class="form-control" value="<?= e($settings['shop_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="phone" class="form-control" value="<?= e($settings['phone'] ?? '') ?>" placeholder="(11) 99999-9999">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Endereço</label>
                <input type="text" name="address" class="form-control" value="<?= e($settings['address'] ?? '') ?>" placeholder="Rua, número, cidade">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Horário de Abertura</label>
                    <input type="time" name="open_time" class="form-control" value="<?= e($settings['open_time']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Horário de Fechamento</label>
                    <input type="time" name="close_time" class="form-control" value="<?= e($settings['close_time']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Duração do Slot (minutos)</label>
                    <select name="slot_duration" class="form-control">
                        <?php foreach ([15, 20, 30, 45, 60] as $d): ?>
                        <option value="<?= $d ?>" <?= $settings['slot_duration'] == $d ? 'selected' : '' ?>><?= $d ?> min</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Dias de Funcionamento</label>
                <div class="days-grid">
                    <?php 
                    $openDays = explode(',', $settings['open_days']);
                    $dayNames = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
                    foreach ($dayNames as $i => $dn): ?>
                    <label class="day-opt">
                        <input type="checkbox" name="open_days[]" value="<?= $i ?>" <?= in_array($i, $openDays) ? 'checked' : '' ?>>
                        <span><?= $dn ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar Configurações</button>
            </div>
        </form>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/admin.php'; ?>
