// Konfirmasi aksi penting (hapus/tolak/dll) untuk semua form bertanda data-confirm
document.addEventListener('submit', function (e) {
    const form = e.target;
    const message = form.getAttribute('data-confirm');
    if (!message) return;

    e.preventDefault();
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, lanjutkan!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#16a34a',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
