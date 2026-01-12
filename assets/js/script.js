// assets/js/script.js

// Konfirmasi sebelum menghapus
function confirmDelete() {
    return confirm("Apakah Anda yakin ingin menghapus data ini?");
}

// Konfirmasi sebelum mengembalikan buku
function confirmReturn() {
    return confirm("Apakah Anda yakin ingin mengembalikan buku ini?");
}

// Toggle form edit
function toggleEditForm(id) {
    const form = document.getElementById('edit-form-' + id);
    if (form) {
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
}

// Validasi form
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            alert(`Field ${input.name} harus diisi!`);
            input.focus();
            isValid = false;
        }
    });

    return isValid;
}

// Auto-hide alerts setelah 5 detik
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        }, 5000);
    });
});

// Search focus
function focusSearch() {
    const searchInput = document.querySelector('input[name="keyword"]');
    if (searchInput) {
        searchInput.focus();
        searchInput.select();
    }
}