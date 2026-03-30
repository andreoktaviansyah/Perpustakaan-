// SweetAlert Handler untuk Admin
console.log('SweetAlert Handler loaded!');

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded!');
    
    // Cek apakah ada session success
    const successMessage = document.querySelector('meta[name="success-message"]');
    console.log('Success meta tag:', successMessage);
    
    if (successMessage) {
        const message = successMessage.getAttribute('content');
        console.log('Success message:', message);
        
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: message,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            position: 'center',
            toast: false,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        });
    }

    // Cek apakah ada session error
    const errorMessage = document.querySelector('meta[name="error-message"]');
    console.log('Error meta tag:', errorMessage);
    
    if (errorMessage) {
        const message = errorMessage.getAttribute('content');
        console.log('Error message:', message);
        
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: message,
            confirmButtonColor: '#0f9d8a',
            confirmButtonText: 'OK',
            showClass: {
                popup: 'animate__animated animate__shakeX'
            }
        });
    }
    
    // Cek sessionStorage untuk berbagai modul
    checkSessionStorage();
});

// Fungsi untuk cek sessionStorage dari berbagai modul
function checkSessionStorage() {
    const modules = ['kategori', 'buku', 'user', 'petugas', 'peminjaman', 'pengembalian', 'ulasan'];
    
    modules.forEach(module => {
        const savedSuccess = sessionStorage.getItem(`${module}_success`);
        if (savedSuccess) {
            console.log(`Found saved ${module} success message:`, savedSuccess);
            sessionStorage.removeItem(`${module}_success`);
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: savedSuccess,
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true
            });
        }
    });
}

// Fungsi konfirmasi hapus (bisa dipanggil dari mana saja)
function confirmDelete(button, title = 'Hapus Data?', text = 'Data akan dihapus permanen!', successMessage = 'Data berhasil dihapus!') {
    console.log('confirmDelete called');
    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Simpan pesan ke sessionStorage sebelum submit
            // Deteksi dari URL untuk menentukan key yang tepat
            const currentPath = window.location.pathname;
            if (currentPath.includes('/kategori')) {
                sessionStorage.setItem('kategori_success', successMessage);
            } else if (currentPath.includes('/buku')) {
                sessionStorage.setItem('buku_success', successMessage);
            } else if (currentPath.includes('/user')) {
                sessionStorage.setItem('user_success', successMessage);
            } else if (currentPath.includes('/petugas')) {
                sessionStorage.setItem('petugas_success', successMessage);
            } else if (currentPath.includes('/peminjaman')) {
                sessionStorage.setItem('peminjaman_success', successMessage);
            } else if (currentPath.includes('/pengembalian')) {
                sessionStorage.setItem('pengembalian_success', successMessage);
            } else if (currentPath.includes('/ulasan')) {
                sessionStorage.setItem('ulasan_success', successMessage);
            } else {
                sessionStorage.setItem('success_message', successMessage);
            }
            button.closest('form').submit();
        }
    });
}
