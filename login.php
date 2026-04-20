<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SPK RDBI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<div class="login-page">

    <!-- Decorative blobs -->
    <div style="position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,0.05);top:-80px;left:-80px;pointer-events:none;"></div>
    <div style="position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(162,155,254,0.12);bottom:60px;right:-40px;pointer-events:none;"></div>

    <div class="login-card">

        <!-- Header with logo -->
        <div class="login-card-header">
            <img src="img/logo.jpeg" alt="Logo RDBI" class="login-logo">
            <h2>SPK RDBI</h2>
            <p>Sistem Penunjang Keputusan &mdash; Universitas Andalas</p>
        </div>

        <!-- Body -->
        <div class="login-card-body">

            <!-- Toast container for login errors -->
            <div id="loginToastContainer" style="margin-bottom:1rem;"></div>

            <?php if (isset($_GET['error'])): ?>
            <script>
            window.__loginError = true;
            </script>
            <?php endif; ?>

            <form action="proses_login.php" method="POST" id="loginForm">
                <div class="mb-3">
                    <label class="form-label" for="username">
                        <i class="fas fa-user me-1" style="color:#6c5ce7;"></i> Username
                    </label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">
                        <i class="fas fa-lock me-1" style="color:#6c5ce7;"></i> Password
                    </label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required style="padding-right:2.75rem;">
                        <button type="button" id="togglePw" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;color:#636e72;cursor:pointer;padding:0;">
                            <i class="fas fa-eye" id="togglePwIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </form>

            <div class="mt-4 text-center">
                <small class="text-muted">
                    Default &mdash; Username: <strong>admin</strong> | Password: <strong>admin123</strong>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Toast area (inline, for login page) -->
<div class="toast-container-custom" id="toastContainer"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* Toast helper (inline since script.js needs sidebar elements) */
const _ToastIcons = {
    success: '<i class="fas fa-check-circle"></i>',
    danger:  '<i class="fas fa-times-circle"></i>',
    warning: '<i class="fas fa-exclamation-triangle"></i>',
    info:    '<i class="fas fa-info-circle"></i>',
};

function showToast(type, title, message, duration = 5000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `toast-custom toast-${type}`;
    toast.innerHTML = `
        <div class="toast-icon">${_ToastIcons[type]}</div>
        <div class="toast-body-custom">
            ${title ? `<div class="toast-title-custom">${title}</div>` : ''}
            ${message ? `<div class="toast-msg-custom">${message}</div>` : ''}
        </div>
        <button class="toast-close" aria-label="Tutup">&times;</button>
    `;
    container.appendChild(toast);
    toast.querySelector('.toast-close').addEventListener('click', () => dismiss(toast));
    const t = setTimeout(() => dismiss(toast), duration);
    toast._t = t;
}

function dismiss(toast) {
    clearTimeout(toast._t);
    toast.classList.add('toast-hiding');
    toast.addEventListener('animationend', () => toast.remove(), { once: true });
}

// Show error toast if login failed
if (window.__loginError) {
    setTimeout(() => showToast('danger', 'Login Gagal', 'Username atau password salah. Silakan coba lagi.'), 200);
}

// Toggle password visibility
document.getElementById('togglePw').addEventListener('click', function() {
    const pw   = document.getElementById('password');
    const icon = document.getElementById('togglePwIcon');
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        pw.type = 'password';
        icon.className = 'fas fa-eye';
    }
});
</script>
</body>
</html>