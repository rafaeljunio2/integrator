// ─── Mobile Navbar Toggle ──────────────────────────────────────────────────
function toggleMenu() {
    const nav = document.getElementById('navbarNav');
    if (nav) nav.classList.toggle('open');
}

// ─── Admin Sidebar Toggle ──────────────────────────────────────────────────
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    if (sidebar) sidebar.classList.toggle('open');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function (e) {
    const sidebar = document.getElementById('adminSidebar');
    const toggle  = document.querySelector('.sidebar-toggle');
    if (
        sidebar &&
        sidebar.classList.contains('open') &&
        !sidebar.contains(e.target) &&
        toggle &&
        !toggle.contains(e.target)
    ) {
        sidebar.classList.remove('open');
    }
});

// ─── Image Preview for File Inputs ────────────────────────────────────────
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview) return;

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ─── Auto-dismiss Alerts ──────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});

// ─── Cart Toast (demo) ────────────────────────────────────────────────────
function addToCart(productId, productName) {
    showToast(`"${productName}" adicionado ao carrinho!`);
}

function showToast(message) {
    const existing = document.getElementById('toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.id = 'toast';
    toast.textContent = message;
    Object.assign(toast.style, {
        position:     'fixed',
        bottom:       '24px',
        right:        '24px',
        background:   '#2d3436',
        color:        '#fff',
        padding:      '12px 20px',
        borderRadius: '8px',
        fontSize:     '0.9rem',
        boxShadow:    '0 4px 16px rgba(0,0,0,0.2)',
        zIndex:       '9999',
        opacity:      '0',
        transition:   'opacity 0.3s ease',
    });

    document.body.appendChild(toast);
    requestAnimationFrame(() => { toast.style.opacity = '1'; });

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
