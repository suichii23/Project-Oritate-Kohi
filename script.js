// JavaScript hanya untuk interaksi tampilan. Login diperiksa di PHP.
const password = document.querySelector('#password');
document.querySelector('#toggle-password')?.addEventListener('click', event => {
 const visible = password.type === 'password'; password.type = visible ? 'text' : 'password';
 const button = event.currentTarget; button.setAttribute('aria-pressed', String(visible)); button.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
});
function info(title, message) { document.querySelector('#dialog-title').textContent = title; document.querySelector('#dialog-message').textContent = message; document.querySelector('#info-dialog').showModal(); }
document.querySelector('#forgot')?.addEventListener('click', () => info('Lupa Password', 'Reset password belum terhubung database. Untuk demo, gunakan username admin dan password admin123.'));
document.querySelectorAll('[data-module]').forEach(button => button.addEventListener('click', () => info(button.dataset.module, 'Halaman ini belum dibuat. Versi ini baru mencakup login dan dashboard.')));
document.querySelector('#notifications')?.addEventListener('click', () => info('Notifikasi', 'Belum ada notifikasi.'));
document.querySelectorAll('.logout-open').forEach(button => button.addEventListener('click', () => document.querySelector('#logout-dialog').showModal()));
document.querySelectorAll('[data-close]').forEach(button => button.addEventListener('click', () => button.closest('dialog').close()));
