<?php $pageTitle = 'Meus Serviços e Preços'; $activeNav = 'services'; ob_start(); ?>

<div class="card card-form">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div>
            <h2 class="card-title">Meus Serviços e Preços</h2>
            <p style="color:var(--gray-500);font-size:14px;margin:4px 0 0">
                Ative os serviços que você realiza e defina seu próprio valor. Se deixar o campo em branco, usa o preço padrão da barbearia.
            </p>
        </div>
    </div>
    <div class="card-body">
        <form action="<?= url('barber/services') ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">

            <?php if (empty($services)): ?>
            <div class="empty-state">
                <div class="empty-icon">💈</div>
                <p>Nenhum serviço cadastrado ainda.<br>Peça ao administrador para criar os serviços.</p>
            </div>
            <?php else: ?>

            <div class="barber-services-list">
                <?php foreach ($services as $svc):
                    $isAssigned    = isset($assignedServices[$svc['id']]);
                    $customPrice   = $assignedServices[$svc['id']] ?? '';
                    $defaultPriceF = 'R$ ' . number_format($svc['price'], 2, ',', '.');
                ?>
                <div class="bsvc-row <?= $isAssigned ? 'bsvc-active' : '' ?>" id="bsvc_<?= $svc['id'] ?>">
                    <div class="bsvc-left">
                        <label class="bsvc-toggle">
                            <input type="checkbox"
                                   name="services[]"
                                   value="<?= $svc['id'] ?>"
                                   <?= $isAssigned ? 'checked' : '' ?>
                                   onchange="toggleService(<?= $svc['id'] ?>, this.checked)">
                            <span class="bsvc-toggle-track"></span>
                        </label>
                        <div class="bsvc-info">
                            <div class="bsvc-name"><?= e($svc['name']) ?></div>
                            <?php if ($svc['description']): ?>
                            <div class="bsvc-desc"><?= e($svc['description']) ?></div>
                            <?php endif; ?>
                            <div class="bsvc-meta">
                                <span class="bsvc-dur">⏱ <?= $svc['duration'] ?> min</span>
                                <span class="bsvc-default-price">Preço padrão: <strong><?= $defaultPriceF ?></strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="bsvc-price-wrap" id="bsvc_price_<?= $svc['id'] ?>" style="<?= $isAssigned ? '' : 'display:none' ?>">
                        <label class="bsvc-price-label">Meu preço</label>
                        <div class="bsvc-price-input-wrap">
                            <span class="bsvc-currency">R$</span>
                            <input type="number"
                                   name="custom_price[<?= $svc['id'] ?>]"
                                   class="form-control bsvc-price-input"
                                   placeholder="<?= number_format($svc['price'], 2, '.', '') ?>"
                                   value="<?= e($customPrice) ?>"
                                   step="0.50"
                                   min="0">
                        </div>
                        <span class="bsvc-price-hint">Em branco = usa padrão</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="form-actions" style="margin-top:32px">
                <button type="submit" class="btn btn-primary">💾 Salvar Serviços e Preços</button>
            </div>

            <?php endif; ?>
        </form>
    </div>
</div>

<script>
function toggleService(id, active) {
    var row       = document.getElementById('bsvc_' + id);
    var priceWrap = document.getElementById('bsvc_price_' + id);
    if (active) {
        row.classList.add('bsvc-active');
        priceWrap.style.display = 'flex';
    } else {
        row.classList.remove('bsvc-active');
        priceWrap.style.display = 'none';
    }
}
</script>

<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/barber.php'; ?>
