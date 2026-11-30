(function () {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-password');
    const iconOpen = document.getElementById('icon-eye-open');
    const iconClosed = document.getElementById('icon-eye-closed');
    const loginForm = document.getElementById('login-form');
    const loginSubmit = document.getElementById('login-submit');
    const loadingScreen = document.getElementById('auth-loading-screen');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', String(isHidden));
            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Lihat password');
            iconOpen.classList.toggle('hidden', isHidden);
            iconClosed.classList.toggle('hidden', !isHidden);
        });
    }

    if (loginForm && loadingScreen) {
        loginForm.addEventListener('submit', function () {
            if (loginSubmit) {
                loginSubmit.disabled = true;
                loginSubmit.textContent = 'Memproses masuk...';
            }
            loadingScreen.classList.remove('is-hidden');
            loadingScreen.setAttribute('aria-hidden', 'false');
        });
    }

    // First-visit loading screen on login + GSAP entrance motion
    window.addEventListener('DOMContentLoaded', function () {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const isFirstVisit = !sessionStorage.getItem('pos_mo_visited');

        if (loadingScreen && isFirstVisit) {
            sessionStorage.setItem('pos_mo_visited', '1');
            loadingScreen.classList.remove('is-hidden');
            loadingScreen.setAttribute('aria-hidden', 'false');
            setTimeout(function () {
                if (typeof gsap !== 'undefined' && !prefersReduced) {
                    gsap.to(loadingScreen, {
                        opacity: 0,
                        duration: 0.35,
                        ease: 'power2.out',
                        onComplete: function () {
                            loadingScreen.classList.add('is-hidden');
                            loadingScreen.style.opacity = '';
                            loadingScreen.setAttribute('aria-hidden', 'true');
                        },
                    });
                } else {
                    loadingScreen.classList.add('is-hidden');
                    loadingScreen.setAttribute('aria-hidden', 'true');
                }
            }, prefersReduced ? 0 : 320);
        }

        if (typeof gsap === 'undefined') return;
        const mm = gsap.matchMedia();
        mm.add('(prefers-reduced-motion: no-preference)', function () {
            gsap.from('[data-login-card]', {
                y: 22,
                opacity: 0,
                duration: 0.55,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
            });
            gsap.from('[data-login-stagger] > *', {
                y: 14,
                opacity: 0,
                duration: 0.45,
                stagger: 0.07,
                delay: 0.12,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
            });
        });
    });
})();
