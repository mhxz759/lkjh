<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($settings['shop_name'] ?? 'BarberPro') ?> — Agendar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/main.css') ?>">
</head>
<body class="book-body">

    <!-- TOPO -->
    <header class="book-header">
        <div class="book-header-inner">
            <div class="book-logo">
                <span class="book-logo-icon">✂</span>
                <span class="book-logo-name"><?= e($settings['shop_name'] ?? 'BarberPro') ?></span>
            </div>
            <div class="book-header-tag">Agendamento Online</div>
        </div>
    </header>

    <!-- FLASH de confirmação / erro -->
    <?php if ($flash): ?>
    <div class="book-flash alert alert-<?= $flash['type'] ?>" id="flashMsg">
        <span><?= e($flash['message']) ?></span>
        <button onclick="this.parentElement.remove()" class="alert-close">×</button>
    </div>
    <?php endif; ?>

    <!-- FORMULÁRIO DE AGENDAMENTO -->
    <main class="book-main">
        <div class="book-wrap">

            <!-- Barra de progresso -->
            <div class="booking-progress">
                <div class="progress-step active" id="prog1"><span>1</span><small>Barbeiro</small></div>
                <div class="progress-line" id="pline1"></div>
                <div class="progress-step" id="prog2"><span>2</span><small>Serviço</small></div>
                <div class="progress-line" id="pline2"></div>
                <div class="progress-step" id="prog3"><span>3</span><small>Horário</small></div>
                <div class="progress-line" id="pline3"></div>
                <div class="progress-step" id="prog4"><span>4</span><small>Dados</small></div>
            </div>

            <form action="<?= url('book') ?>" method="POST" id="bookingForm">
                <input type="hidden" name="csrf_token" value="<?= csrf() ?>">

                <!-- ── PASSO 1: Barbeiro ── -->
                <div class="booking-step active" id="step1">
                    <div class="step-header">
                        <div class="step-num">1</div>
                        <div>
                            <div class="step-label">Passo 1 de 4</div>
                            <div class="step-title">Quem vai te atender?</div>
                        </div>
                    </div>

                    <?php if (empty($barbers)): ?>
                    <div class="empty-booking">Nenhum barbeiro disponível no momento. Volte em breve!</div>
                    <?php else: ?>
                    <div class="booking-barbers">
                        <?php foreach ($barbers as $barber): ?>
                        <label class="booking-barber-opt">
                            <input type="radio" name="barber_id" value="<?= $barber['id'] ?>"
                                   onchange="onBarberChange(<?= $barber['id'] ?>, '<?= e(addslashes($barber['name'])) ?>')">
                            <div class="booking-barber-card">
                                <?php if ($barber['photo']): ?>
                                <img src="<?= url($barber['photo']) ?>" class="bbo-photo" alt="<?= e($barber['name']) ?>">
                                <?php else: ?>
                                <div class="bbo-photo-placeholder"><?= strtoupper(substr($barber['name'], 0, 1)) ?></div>
                                <?php endif; ?>
                                <span class="bbo-name"><?= e($barber['name']) ?></span>
                                <?php if (!empty($barber['services'])): ?>
                                <span class="bbo-count"><?= count($barber['services']) ?> serviços</span>
                                <?php endif; ?>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <div id="alertStep1"></div>
                    <button type="button" class="btn btn-primary btn-full mt-20" onclick="goToStep(2)">Continuar →</button>
                    <?php endif; ?>
                </div>

                <!-- ── PASSO 2: Serviço (instantâneo) ── -->
                <div class="booking-step" id="step2">
                    <div class="step-header">
                        <div class="step-num">2</div>
                        <div>
                            <div class="step-label">Passo 2 de 4</div>
                            <div class="step-title">Qual serviço você quer?</div>
                        </div>
                    </div>
                    <div class="services-grid" id="servicesGrid"></div>
                    <div id="noServices" class="empty-booking" style="display:none">
                        Este barbeiro ainda não tem serviços cadastrados.
                    </div>
                    <input type="hidden" name="service_id" id="selectedServiceId">
                    <div id="alertStep2"></div>
                    <div class="step-nav">
                        <button type="button" class="btn btn-outline" onclick="goToStep(1)">← Voltar</button>
                        <button type="button" class="btn btn-primary" onclick="goToStep(3)">Continuar →</button>
                    </div>
                </div>

                <!-- ── PASSO 3: Data e Horário ── -->
                <div class="booking-step" id="step3">
                    <div class="step-header">
                        <div class="step-num">3</div>
                        <div>
                            <div class="step-label">Passo 3 de 4</div>
                            <div class="step-title">Quando você quer vir?</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Escolha a data</label>
                        <input type="date" name="date" id="dateInput" class="form-control"
                               min="<?= date('Y-m-d') ?>"
                               value="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                               onchange="loadSlots()" required>
                    </div>

                    <div id="slotsLoading" class="loading-pill" style="display:none">
                        <span class="spinner"></span> Verificando disponibilidade...
                    </div>
                    <div id="slotsSection" style="display:none">
                        <label class="form-label" style="display:block;margin-bottom:10px">Horários disponíveis</label>
                        <div id="slotsGrid" class="slots-grid"></div>
                    </div>

                    <input type="hidden" name="time" id="selectedTime">
                    <div id="alertStep3"></div>
                    <div class="step-nav" style="margin-top:24px">
                        <button type="button" class="btn btn-outline" onclick="goToStep(2)">← Voltar</button>
                        <button type="button" class="btn btn-primary" onclick="goToStep(4)">Continuar →</button>
                    </div>
                </div>

                <!-- ── PASSO 4: Dados do cliente ── -->
                <div class="booking-step" id="step4">
                    <div class="step-header">
                        <div class="step-num">4</div>
                        <div>
                            <div class="step-label">Passo 4 de 4</div>
                            <div class="step-title">Seus dados</div>
                        </div>
                    </div>

                    <div class="booking-summary" id="bookingSummary"></div>

                    <div class="form-group">
                        <label class="form-label">Seu nome completo *</label>
                        <input type="text" name="client_name" class="form-control"
                               placeholder="Ex: João Silva" required autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">WhatsApp / Telefone *</label>
                        <input type="tel" name="client_phone" id="phoneInput" class="form-control"
                               placeholder="(11) 99999-9999" required autocomplete="tel">
                    </div>

                    <div class="payment-notice">
                        <span class="pay-icon">💰</span>
                        <span>Pagamento presencial na barbearia — sem necessidade de cartão agora.</span>
                    </div>

                    <div id="alertStep4"></div>
                    <div class="step-nav">
                        <button type="button" class="btn btn-outline" onclick="goToStep(3)">← Voltar</button>
                        <button type="submit" class="btn btn-gold btn-confirm">✓ Confirmar Agendamento</button>
                    </div>
                </div>

            </form>
        </div>
    </main>

    <!-- DADOS PRÉ-CARREGADOS (sem AJAX) -->
    <script>
    // URLs corretas — geradas no servidor para evitar problema com subdiretórios
    const SLOTS_URL = '<?= url('slots') ?>';

    // Todos os serviços de cada barbeiro embutidos no HTML — acesso instantâneo
    const BARBERS_SERVICES = <?= json_encode(
        array_reduce($barbers, function($carry, $b) {
            $carry[(string)$b['id']] = array_map(function($s) {
                return [
                    'id'          => (int)$s['id'],
                    'name'        => $s['name'],
                    'description' => $s['description'] ?? '',
                    'duration'    => (int)$s['duration'],
                    'price'       => (float)$s['final_price'],
                ];
            }, $b['services']);
            return $carry;
        }, []),
        JSON_UNESCAPED_UNICODE
    ) ?>;

    let selectedBarberId  = null;
    let selectedBarberName = '';
    let selectedServiceName = '';
    let selectedServicePrice = '';

    // ── Barbeiro selecionado ──
    function onBarberChange(id, name) {
        selectedBarberId  = id;
        selectedBarberName = name;
        // Limpa seleção de serviço anterior
        document.getElementById('selectedServiceId').value = '';
        selectedServiceName  = '';
        selectedServicePrice = '';
        renderServices(id);
    }

    // ── Renderiza serviços INSTANTANEAMENTE (sem fetch) ──
    function renderServices(barberId) {
        const grid   = document.getElementById('servicesGrid');
        const noSvc  = document.getElementById('noServices');
        const key    = String(barberId);
        const list   = BARBERS_SERVICES[key] || [];

        grid.innerHTML = '';
        noSvc.style.display = 'none';

        if (list.length === 0) {
            noSvc.style.display = 'block';
            return;
        }

        list.forEach(s => {
            const price  = 'R$ ' + s.price.toFixed(2).replace('.', ',');
            const label  = document.createElement('label');
            label.className = 'service-opt';
            label.innerHTML =
                '<input type="radio" name="_svc" value="' + s.id + '">' +
                '<div class="service-card">' +
                    '<div class="svc-name">' + escHtml(s.name) + '</div>' +
                    (s.description ? '<div class="svc-desc">' + escHtml(s.description) + '</div>' : '') +
                    '<div class="svc-meta">' +
                        '<span class="svc-price">' + price + '</span>' +
                        '<span class="svc-dur">' + s.duration + ' min</span>' +
                    '</div>' +
                '</div>';
            label.querySelector('input').addEventListener('change', function() {
                document.getElementById('selectedServiceId').value = s.id;
                selectedServiceName  = s.name;
                selectedServicePrice = price;
            });
            grid.appendChild(label);
        });
    }

    // ── Carrega horários disponíveis (necessita data + barbeiro) ──
    function loadSlots() {
        const date = document.getElementById('dateInput').value;
        if (!date || !selectedBarberId) return;

        const loading = document.getElementById('slotsLoading');
        const section = document.getElementById('slotsSection');
        const grid    = document.getElementById('slotsGrid');

        loading.style.display = 'flex';
        section.style.display = 'none';
        grid.innerHTML = '';
        document.getElementById('selectedTime').value = '';

        // Monta URL corretamente — sem dupla barra
        const url = SLOTS_URL + '?barber_id=' + encodeURIComponent(selectedBarberId) + '&date=' + encodeURIComponent(date);

        fetch(url)
            .then(function(r) {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(function(data) {
                loading.style.display = 'none';
                section.style.display = 'block';

                if (data.message) {
                    grid.innerHTML = '<p class="slots-msg">' + escHtml(data.message) + '</p>';
                    return;
                }
                if (!data.slots || data.slots.length === 0) {
                    grid.innerHTML = '<p class="slots-msg">Nenhum horário disponível neste dia.</p>';
                    return;
                }

                data.slots.forEach(function(s) {
                    const btn = document.createElement('button');
                    btn.type      = 'button';
                    btn.textContent = s.time;
                    btn.className = 'slot-btn' + (s.available ? '' : ' slot-unavailable');
                    btn.disabled  = !s.available;
                    if (s.available) {
                        btn.onclick = function() {
                            document.querySelectorAll('.slot-btn').forEach(function(b) {
                                b.classList.remove('slot-selected');
                            });
                            btn.classList.add('slot-selected');
                            document.getElementById('selectedTime').value = s.time;
                        };
                    }
                    grid.appendChild(btn);
                });
            })
            .catch(function(err) {
                loading.style.display = 'none';
                section.style.display = 'block';
                grid.innerHTML = '<p class="slots-msg">Não foi possível carregar os horários. Tente selecionar a data novamente.</p>';
                console.error('Slots error:', err);
            });
    }

    // ── Resumo do agendamento ──
    function updateSummary() {
        const date = document.getElementById('dateInput').value;
        const time = document.getElementById('selectedTime').value;
        const el   = document.getElementById('bookingSummary');
        if (!el) return;

        const fmtDate = function(d) {
            const [y, m, dd] = d.split('-');
            return dd + '/' + m + '/' + y;
        };

        let html = '<div class="sum-title">Resumo do seu agendamento</div>';
        if (selectedBarberName) html += '<div class="sum-item"><span class="sum-label">Barbeiro</span><span class="sum-val">' + escHtml(selectedBarberName) + '</span></div>';
        if (selectedServiceName) html += '<div class="sum-item"><span class="sum-label">Serviço</span><span class="sum-val">' + escHtml(selectedServiceName) + ' <span class="sum-price">' + selectedServicePrice + '</span></span></div>';
        if (date) html += '<div class="sum-item"><span class="sum-label">Data</span><span class="sum-val">' + fmtDate(date) + '</span></div>';
        if (time) html += '<div class="sum-item"><span class="sum-label">Horário</span><span class="sum-val">' + time + '</span></div>';
        el.innerHTML = html;
    }

    // ── Navega entre passos ──
    function goToStep(n) {
        // Validações
        if (n === 2) {
            const checked = document.querySelector('[name="barber_id"]:checked');
            if (!checked) { showAlert('alertStep1', 'Selecione um barbeiro para continuar.'); return; }
            renderServices(selectedBarberId);
        }
        if (n === 3) {
            if (!document.getElementById('selectedServiceId').value) {
                showAlert('alertStep2', 'Selecione um serviço para continuar.');
                return;
            }
            // Auto-carrega slots com data pré-definida (amanhã)
            setTimeout(loadSlots, 80);
        }
        if (n === 4) {
            if (!document.getElementById('dateInput').value) {
                showAlert('alertStep3', 'Selecione uma data.');
                return;
            }
            if (!document.getElementById('selectedTime').value) {
                showAlert('alertStep3', 'Selecione um horário disponível.');
                return;
            }
            updateSummary();
        }

        // Mostra o passo correto
        document.querySelectorAll('.booking-step').forEach(function(s, i) {
            s.classList.toggle('active', i + 1 === n);
        });

        // Progresso visual
        for (var i = 1; i <= 4; i++) {
            var p = document.getElementById('prog' + i);
            if (p) p.classList.toggle('active', i <= n);
            if (i < 4) {
                var l = document.getElementById('pline' + i);
                if (l) l.classList.toggle('active', i < n);
            }
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // ── Alerta inline ──
    function showAlert(containerId, msg) {
        const el = document.getElementById(containerId);
        if (!el) return;
        el.innerHTML = '<div class="inline-alert">' + escHtml(msg) + '</div>';
        setTimeout(function() { el.innerHTML = ''; }, 3500);
    }

    // ── Escape HTML ──
    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ── Máscara de telefone ──
    document.addEventListener('DOMContentLoaded', function() {
        var phone = document.getElementById('phoneInput');
        if (phone) {
            phone.addEventListener('input', function() {
                var v = this.value.replace(/\D/g, '').slice(0, 11);
                if (v.length > 6)      v = '(' + v.slice(0,2) + ') ' + v.slice(2,7) + '-' + v.slice(7);
                else if (v.length > 2) v = '(' + v.slice(0,2) + ') ' + v.slice(2);
                else if (v.length > 0) v = '(' + v;
                this.value = v;
            });
        }

        // Rola até a mensagem de confirmação/erro se vier do POST
        var flash = document.getElementById('flashMsg');
        if (flash) flash.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
    </script>

    <script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
