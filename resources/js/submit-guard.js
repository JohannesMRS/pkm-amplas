// Mencegah form terkirim dua kali. Tombol dinonaktifkan setelah browser mengambil
// nilai form, lalu diaktifkan lagi jika halaman dibuka dari tombol Kembali.
document.addEventListener('submit', (event) => {
    const form = event.target;
    const method = (event.submitter?.getAttribute('formmethod') ?? form.getAttribute('method') ?? 'get').toLowerCase();

    if (event.defaultPrevented || method !== 'post') {
        return;
    }

    const button = event.submitter;

    if (!button) {
        return;
    }

    setTimeout(() => {
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
    });
});

window.addEventListener('pageshow', (event) => {
    if (!event.persisted) {
        return;
    }

    document.querySelectorAll('button[aria-busy="true"]').forEach((button) => {
        button.disabled = false;
        button.removeAttribute('aria-busy');
    });
});
