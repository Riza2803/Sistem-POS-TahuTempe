(function () {
    document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.dataset.passwordToggle;
            const input = document.getElementById(targetId);
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Lihat password');

            const openIcon = btn.querySelector('[data-eye-open]');
            const closedIcon = btn.querySelector('[data-eye-closed]');
            if (openIcon) openIcon.classList.toggle('hidden', isHidden);
            if (closedIcon) closedIcon.classList.toggle('hidden', !isHidden);
        });
    });
})();
