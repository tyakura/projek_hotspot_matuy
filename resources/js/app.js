// Interaksi UI Smart Hotspot Management System.
// Tanpa framework — cukup untuk toggle password, dialog konfirmasi,
// notifikasi flash, dan drawer sidebar mobile.

document.addEventListener('DOMContentLoaded', () => {
    // Toggle tampil/sembunyikan password.
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.passwordToggle);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            const icon = btn.querySelector('svg');
            if (icon) {
                const eye = '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>';
                const eyeOff = '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/>';
                const base = 'M2 12s3-7 10-7 10 7 10 7'; // placeholder, replaced below
                icon.innerHTML = show ? eyeOff : eye;
            }
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // Dialog konfirmasi untuk aksi destruktif.
    const modal = document.querySelector('[data-confirm-modal]');
    if (modal) {
        let pendingForm = null;
        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                pendingForm = form;
                const [title, body] = form.dataset.confirm.split('|');
                modal.querySelector('[data-confirm-title]').textContent = title || 'Konfirmasi';
                modal.querySelector('[data-confirm-body]').textContent = body || '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });
        const close = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            pendingForm = null;
        };
        modal.querySelector('[data-confirm-cancel]').addEventListener('click', close);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) close();
        });
        modal.querySelector('[data-confirm-ok]').addEventListener('click', () => {
            if (pendingForm) pendingForm.submit();
            close();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') close();
        });
    }

    // Toast flash otomatis hilang setelah 6 detik.
    document.querySelectorAll('[data-toast]').forEach((el) => {
        setTimeout(() => {
            el.style.transition = 'opacity .4s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        }, 6000);
    });

    // Drawer sidebar mobile.
    const overlay = document.querySelector('[data-sidebar-overlay]');
    const drawer = document.querySelector('[data-sidebar-drawer]');
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const openDrawer = () => {
        drawer?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
    };
    const closeDrawer = () => {
        drawer?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
    };
    toggle?.addEventListener('click', () => (drawer?.classList.contains('-translate-x-full') ? openDrawer() : closeDrawer()));
    overlay?.addEventListener('click', closeDrawer);
});
