<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);

// Map icon & label for topbar title
$page_labels = [
    'home.php'        => ['icon' => 'fa-tachometer-alt', 'label' => 'Dashboard'],
    'kriteria.php'    => ['icon' => 'fa-list-check',     'label' => 'Kelola Kriteria'],
    'alternatif.php'  => ['icon' => 'fa-users',          'label' => 'Kelola Alternatif'],
    'perhitungan.php' => ['icon' => 'fa-calculator',     'label' => 'Perhitungan WP'],
    'tim.php'         => ['icon' => 'fa-people-group',   'label' => 'Tim Pengembang'],
];
$current_label = $page_labels[$current_page] ?? ['icon' => 'fa-circle', 'label' => $page_title ?? 'SPK RDBI'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'SPK RDBI'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<!-- Mobile Sidebar Toggle -->
<button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">

    <!-- Brand -->
    <a href="home.php" class="sidebar-brand">
        <img src="img/logo.jpeg" alt="Logo RDBI">
        <div class="sidebar-brand-text">
            <span class="sidebar-brand-title">SPK RDBI</span>
            <span class="sidebar-brand-sub">Universitas Andalas</span>
        </div>
    </a>

    <!-- User Info -->
    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
        </div>
        <div>
            <div class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
            <div class="sidebar-user-role">Administrator</div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="sidebar-nav-label">Menu Utama</div>

        <a href="home.php" class="sidebar-nav-item <?php echo $current_page == 'home.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>

        <a href="kriteria.php" class="sidebar-nav-item <?php echo $current_page == 'kriteria.php' ? 'active' : ''; ?>">
            <i class="fas fa-list-check"></i>
            <span>Kelola Kriteria</span>
        </a>

        <a href="alternatif.php" class="sidebar-nav-item <?php echo $current_page == 'alternatif.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Kelola Alternatif</span>
        </a>

        <a href="perhitungan.php" class="sidebar-nav-item <?php echo $current_page == 'perhitungan.php' ? 'active' : ''; ?>">
            <i class="fas fa-calculator"></i>
            <span>Perhitungan WP</span>
        </a>

        <div class="sidebar-nav-label mt-2">Informasi</div>

        <a href="tim.php" class="sidebar-nav-item <?php echo $current_page == 'tim.php' ? 'active' : ''; ?>">
            <i class="fas fa-people-group"></i>
            <span>Tim Pengembang</span>
        </a>
    </nav>

    <!-- Footer / Logout -->
    <div class="sidebar-footer">
        <a href="logout.php" class="sidebar-logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
    </div>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-content">

    <!-- Top Bar -->
    <header class="topbar">
        <img src="img/logo.jpeg" alt="Logo RDBI" class="topbar-logo d-none d-lg-block">
        <div class="topbar-title">
            <i class="fas <?php echo $current_label['icon']; ?> me-2" style="color:#6c5ce7;"></i>
            <?php echo $current_label['label']; ?>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge" style="background:rgba(108,92,231,0.12);color:#4834d4;font-weight:600;font-size:.75rem;">
                <i class="fas fa-circle me-1" style="font-size:.5rem;color:#00b894;"></i>Online
            </span>
        </div>
    </header>

    <!-- Page Content -->
    <div class="page-content">

    <!-- ===== TOAST NOTIFICATION CONTAINER ===== -->
    <div class="toast-container-custom" id="toastContainer"></div>

    <?php
    // Auto-show toast if status param present
    $status = $_GET['status'] ?? '';
    $msg_get = htmlspecialchars($_GET['msg'] ?? '');

    // Context-aware toast based on page
    $is_kriteria = ($current_page === 'kriteria.php');

    $toast_map = [
        'added'       => $is_kriteria
                            ? ['success', 'Berhasil!', 'Kriteria baru berhasil ditambahkan.']
                            : ['success', 'Berhasil!', 'Alternatif berhasil ditambahkan.'],
        'updated'     => ['success', 'Berhasil!', 'Alternatif berhasil diperbarui.'],
        'deleted'     => $is_kriteria
                            ? ['warning', 'Dihapus!', 'Kriteria berhasil dihapus. Pastikan total bobot tetap 1.']
                            : ['success', 'Berhasil!', 'Data berhasil dihapus.'],
        'nilai_saved' => ['success', 'Berhasil!', 'Nilai berhasil disimpan.'],
        'error'       => ['danger',  'Gagal!',    $msg_get ?: 'Terjadi kesalahan.'],
        'success'     => ['success', 'Berhasil!', 'Kriteria & bobot berhasil disimpan.'],
        'added_ok'    => ['success', 'Berhasil!', 'Kriteria baru berhasil ditambahkan.'],
        'invalid_bobot' => ['danger', 'Gagal!',   'Total bobot harus sama dengan 1.'],
    ];

    // Map 'added' from kriteria vs alternatif context — both use same key, that's fine
    if ($status && isset($toast_map[$status])) {
        [$type, $title, $text] = $toast_map[$status];
        echo "<script>
        window.__initialToast = { type: '$type', title: " . json_encode($title) . ", text: " . json_encode($text) . " };
        </script>";
    }
    ?>