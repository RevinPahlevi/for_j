<?php
$page_title = 'Dashboard - SPK RDBI';
require_once 'db.php';
require_once 'header.php';

$stmt = $pdo->query("SELECT COUNT(*) as total FROM kriteria");
$total_kriteria = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM alternatif");
$total_alternatif = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id");
$kriteria_list = $stmt->fetchAll();

// Total bobot
$total_bobot = 0;
foreach ($kriteria_list as $k) $total_bobot += $k['bobot'];
?>

<div class="page-header">
    <h2><i class="fas fa-tachometer-alt"></i>Dashboard</h2>
    <span class="badge" style="background:var(--primary-soft);color:var(--primary);font-size:.8rem;padding:.5rem 1rem;">
        <?php echo date('l, d F Y'); ?>
    </span>
</div>

<!-- Welcome Card -->
<div class="card" style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-mid) 100%);border:none;">
    <div class="card-body" style="padding:1.75rem;">
        <div class="d-flex align-items-center gap-3">
            <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-graduation-cap" style="color:white;font-size:1.4rem;"></i>
            </div>
            <div>
                <h5 style="color:white;font-weight:800;margin:0 0 .2rem;">Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h5>
                <p style="color:rgba(255,255,255,.75);margin:0;font-size:.875rem;">
                    Sistem Penunjang Keputusan Seleksi Asisten KK RDBI menggunakan Metode <strong>Weighted Product (WP)</strong>.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card stat-card mb-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Kriteria</div>
                        <div class="stat-value"><?php echo $total_kriteria; ?></div>
                    </div>
                    <div class="stat-icon purple">
                        <i class="fas fa-list-check"></i>
                    </div>
                </div>
                <a href="kriteria.php" class="btn btn-primary btn-sm mt-3" style="font-size:.78rem;">
                    <i class="fas fa-arrow-right"></i> Kelola Kriteria
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card stat-card-alt mb-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Alternatif</div>
                        <div class="stat-value"><?php echo $total_alternatif; ?></div>
                    </div>
                    <div class="stat-icon lavender">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <a href="alternatif.php" class="btn btn-primary btn-sm mt-3" style="font-size:.78rem;">
                    <i class="fas fa-arrow-right"></i> Kelola Alternatif
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Kriteria & Bobot -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-table" style="color:#6c5ce7;"></i>
        <h5>Ringkasan Kriteria &amp; Bobot</h5>
        <?php if (abs($total_bobot - 1.0) < 0.001): ?>
            <span class="badge bg-success ms-auto"><i class="fas fa-check me-1"></i>Bobot Valid</span>
        <?php else: ?>
            <span class="badge bg-danger ms-auto"><i class="fas fa-times me-1"></i>Bobot Tidak Valid</span>
        <?php endif; ?>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="table table-hover mb-0 table-purple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Tipe</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($kriteria_list as $k):
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($k['nama_kriteria']); ?></td>
                        <td><strong><?php echo number_format($k['bobot'], 2); ?></strong></td>
                        <td>
                            <span class="badge bg-<?php echo $k['tipe'] == 'benefit' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($k['tipe']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background:#f8f9fa;">
                        <td colspan="2" class="text-end fw-bold" style="font-size:.85rem;color:#636e72;">Total Bobot:</td>
                        <td>
                            <strong style="color:<?php echo abs($total_bobot - 1.0) < 0.001 ? '#00b894' : '#d63031'; ?>;">
                                <?php echo number_format($total_bobot, 2); ?>
                            </strong>
                        </td>
                        <td>
                            <?php if (abs($total_bobot - 1.0) < 0.001): ?>
                                <span class="badge bg-success"><i class="fas fa-check"></i> Valid</span>
                            <?php else: ?>
                                <span class="badge bg-danger"><i class="fas fa-times"></i> Harus 1.00</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-bolt" style="color:#6c5ce7;"></i>
        <h5>Aksi Cepat</h5>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            <a href="alternatif.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Tambah Alternatif</a>
            <a href="kriteria.php"   class="btn btn-success"><i class="fas fa-plus-circle"></i> Tambah Kriteria</a>
            <a href="perhitungan.php" class="btn btn-info"><i class="fas fa-calculator"></i> Lihat Perhitungan</a>
            <a href="tim.php"        class="btn btn-secondary"><i class="fas fa-people-group"></i> Tim Pengembang</a>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>