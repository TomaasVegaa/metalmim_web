/**
 * MetalMim Admin - JavaScript
 */

function toggleSidebar() {
    document.querySelector('.admin-sidebar').classList.toggle('show');
}

function confirmDelete(msg) {
    return confirm(msg || '¿Estás seguro de eliminar esto?');
}

// Auto-hide alerts after 3 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }, 3000);
    });
});
