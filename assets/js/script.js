// ZAAYKA DESI KITCHEN - main JavaScript
document.addEventListener('DOMContentLoaded', function () {

    // 1. Mobile hamburger menu
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            const open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // 2. Category filters (menu and gallery)
    document.querySelectorAll('[data-filter-group]').forEach(function (bar) {
        const buttons = bar.querySelectorAll('.filter-btn');
        const targets = document.querySelectorAll(bar.dataset.filterGroup);
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                buttons.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                const f = btn.dataset.filter;
                targets.forEach(function (t) {
                    t.style.display = (f === 'all' || t.dataset.category === f) ? '' : 'none';
                });
            });
        });
    });

    // 3. Scroll reveal animation
    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach(function (el) { io.observe(el); });
    } else {
        reveals.forEach(function (el) { el.classList.add('visible'); });
    }

    // 4. Loading feedback on form submit
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                setTimeout(function () {
                    btn.disabled = true;
                    btn.textContent = 'Please wait...';
                }, 0);
            }
        });
    });

    // 5. Hide flash messages after 5 seconds
    document.querySelectorAll('.flash').forEach(function (msg) {
        setTimeout(function () {
            msg.style.transition = 'opacity .6s';
            msg.style.opacity = '0';
        }, 5000);
    });

    // 6. Checkout: "Use my current location" button (GPS coordinates)
    const detectBtn = document.getElementById('detectLocation');
    if (detectBtn) {
        detectBtn.addEventListener('click', function () {
            const status = document.getElementById('locationStatus');
            if (!navigator.geolocation) {
                status.textContent = 'Your browser cannot detect location. Please type your location instead.';
                return;
            }
            status.textContent = 'Detecting your location...';
            navigator.geolocation.getCurrentPosition(function (pos) {
                document.getElementById('latitude').value = pos.coords.latitude.toFixed(7);
                document.getElementById('longitude').value = pos.coords.longitude.toFixed(7);
                status.textContent = 'Location captured. It will be saved with your order.';
            }, function () {
                status.textContent = 'Could not get your location. Please allow location access, or type your location below.';
            }, { enableHighAccuracy: true, timeout: 10000 });
        });
    }
});

// 7. Staggered animation: grid items appear one after another
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.grid, .gallery-grid, .stats, .stat-cards').forEach(function (group) {
        Array.from(group.children).forEach(function (child, index) {
            child.style.transitionDelay = (index * 0.08) + 's';
            child.style.animationDelay = (index * 0.08) + 's';
        });
    });
});
