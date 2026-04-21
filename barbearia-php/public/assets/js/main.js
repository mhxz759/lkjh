// Sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (sidebar) sidebar.classList.toggle('open');
    if (overlay) overlay.classList.toggle('open');
}

// Auto dismiss alerts
document.addEventListener('DOMContentLoaded', function() {
    const alert = document.getElementById('alertMsg');
    if (alert) {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    }

    // Service checkbox toggle custom price
    document.querySelectorAll('.svc-check').forEach(function(chk) {
        chk.addEventListener('change', function() {
            const id = this.dataset.id;
            const wrap = document.getElementById('cp_' + id);
            if (wrap) {
                wrap.classList.toggle('visible', this.checked);
            }
        });
    });

    // Phone mask
    const phoneInputs = document.querySelectorAll('[type=tel]');
    phoneInputs.forEach(function(inp) {
        inp.addEventListener('input', function() {
            let v = this.value.replace(/\D/g, '');
            if (v.length > 11) v = v.slice(0, 11);
            if (v.length > 6) {
                v = '(' + v.slice(0,2) + ') ' + v.slice(2,7) + '-' + v.slice(7);
            } else if (v.length > 2) {
                v = '(' + v.slice(0,2) + ') ' + v.slice(2);
            } else if (v.length > 0) {
                v = '(' + v;
            }
            this.value = v;
        });
    });

    // Animate elements on scroll
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) {
                if (e.isIntersecting) {
                    e.target.style.opacity = '1';
                    e.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.barber-card, .stat-card').forEach(function(el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    }
});
