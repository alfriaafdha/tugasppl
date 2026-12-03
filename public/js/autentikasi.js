document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', `${show ? 'Sembunyikan' : 'Tampilkan'} kata sandi`);
            button.setAttribute('aria-pressed', String(show));
            button.querySelector('[data-eye-open]')?.toggleAttribute('hidden', show);
            button.querySelector('[data-eye-closed]')?.toggleAttribute('hidden', !show);
        });
    });

    document.querySelectorAll('[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            if (!form.reportValidity()) return;
            const button = form.querySelector('.submit-button');
            if (!button) return;
            button.disabled = true;
            button.classList.add('is-loading');
            button.setAttribute('aria-busy', 'true');
            const label = button.querySelector('[data-button-label]');
            if (label) label.textContent = 'Memproses…';
        });
    });

    const password = document.querySelector('[data-strength-input]');
    const bar = document.querySelector('[data-strength-bar]');
    const label = document.querySelector('[data-strength-label]');
    if (password && bar && label) {
        password.addEventListener('input', () => {
            const value = password.value;
            let score = 0;
            if (value.length >= 8) score++;
            if (/[a-z]/i.test(value) && /[0-9]/.test(value)) score++;
            if (/[^a-z0-9]/i.test(value)) score++;
            bar.style.width = `${score * 33.333}%`;
            bar.style.background = score < 2 ? '#e5484d' : score === 2 ? '#e5a000' : '#198754';
            label.textContent = value.length === 0 ? 'Gunakan minimal 8 karakter, huruf, dan angka.' : ['Perlu diperkuat', 'Cukup kuat', 'Kuat'][score - 1] || 'Perlu diperkuat';
        });
    }
});
