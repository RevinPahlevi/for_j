<?php
$page_title = 'Tim Pengembang - SPK RDBI';
require_once 'db.php';
require_once 'header.php';

$team = [
    [
        'nama'  => 'Febiola Ramli',
        'nim'   => '2411521008',
        'foto'  => 'img/feb.jpeg',
        'tugas' => 'Frontend Developer',
    ],
    [
        'nama'  => 'Zilfa Julyafitri',
        'nim'   => '2411521013',
        'foto'  => 'img/jip.jpeg',
        'tugas' => 'Backend Developer',
    ],
    [
        'nama'  => 'Dwigo Fajar Briliano',
        'nim'   => '2411521014',
        'foto'  => 'img/JJ.jpeg',
        'tugas' => 'System Analyst',
    ],
    [
        'nama'  => 'Vanesa Gociardi',
        'nim'   => '2411522032',
        'foto'  => 'img/nes.jpeg',
        'tugas' => 'Database Engineer',
    ],
];
?>

<div class="page-header">
    <h2><i class="fas fa-people-group"></i>Tim Pengembang</h2>
</div>

<!-- Info Banner -->
<div class="card" style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-mid) 100%);border:none;margin-bottom:2rem;">
    <div class="card-body text-center" style="padding:2.5rem 2rem;">
        <img src="img/logo.jpeg" alt="Logo RDBI"
             style="width:72px;height:72px;object-fit:contain;border-radius:50%;border:3px solid rgba(255,255,255,.4);background:white;padding:4px;margin-bottom:1rem;">
        <h3 style="color:white;font-weight:800;margin-bottom:.4rem;">Kelompok 5</h3>
        <p style="color:rgba(255,255,255,.8);margin-bottom:0;font-size:.9rem;">
            Sistem Penunjang Keputusan &mdash; Jurusan Sistem Informasi, Universitas Andalas
        </p>
        <div style="margin-top:1rem;">
            <span class="badge" style="background:rgba(255,255,255,.2);color:white;font-size:.8rem;padding:.5rem 1rem;">
                <i class="fas fa-code me-1"></i>SPK RDBI — Metode Weighted Product (WP)
            </span>
        </div>
    </div>
</div>

<!-- Team Cards -->
<div class="row g-4 justify-content-center">
    <?php foreach ($team as $index => $member): ?>
    <div class="col-sm-6 col-lg-3">
        <div class="card team-card h-100" style="animation-delay: <?= $index * 0.1; ?>s;">
            <div class="card-body d-flex flex-column align-items-center" style="padding:2rem 1.5rem;">

                <!-- Rank Badge -->
                <div style="position:absolute;top:1rem;right:1rem;">
                    <span class="badge" style="background:var(--primary-soft);color:var(--primary);font-size:.75rem;font-weight:700;">
                        #<?= $index + 1; ?>
                    </span>
                </div>

                <!-- Avatar -->
                <div style="position:relative;margin-bottom:1.25rem;">
                    <img src="<?= htmlspecialchars($member['foto']); ?>"
                         alt="<?= htmlspecialchars($member['nama']); ?>"
                         class="team-card-avatar"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($member['nama']); ?>&background=6c5ce7&color=fff&size=110'">
                    <div style="position:absolute;bottom:4px;right:4px;width:20px;height:20px;border-radius:50%;background:#00b894;border:2px solid white;"></div>
                </div>

                <!-- Info -->
                <div class="team-card-name"><?= htmlspecialchars($member['nama']); ?></div>
                <div class="team-card-nim"><i class="fas fa-id-card me-1"></i><?= htmlspecialchars($member['nim']); ?></div>

                <!-- Tags -->
                <div class="d-flex flex-wrap gap-1 justify-content-center mt-auto pt-2">
                    <span class="team-card-badge"><?= htmlspecialchars($member['tugas']); ?></span>
                    <span class="team-card-badge" style="background:#e8f5e9;color:#00695c;">Sistem Informasi</span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Extra Info -->
<div class="card mt-4">
    <div class="card-header">
        <i class="fas fa-info-circle" style="color:#6c5ce7;"></i>
        <h5>Tentang Proyek</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div style="background:var(--primary-soft);border-radius:var(--radius-md);padding:1.25rem;">
                    <h6 class="fw-bold" style="color:var(--primary);margin-bottom:.75rem;">
                        <i class="fas fa-project-diagram me-2"></i>Informasi Proyek
                    </h6>
                    <table style="font-size:.85rem;width:100%;">
                        <tr><td style="width:40%;color:#636e72;padding:.3rem 0;">Nama Sistem</td><td style="font-weight:600;">SPK Seleksi Asisten RDBI</td></tr>
                        <tr><td style="color:#636e72;padding:.3rem 0;">Metode</td><td style="font-weight:600;">Weighted Product (WP)</td></tr>
                        <tr><td style="color:#636e72;padding:.3rem 0;">Jurusan</td><td style="font-weight:600;">Sistem Informasi</td></tr>
                        <tr><td style="color:#636e72;padding:.3rem 0;">Universitas</td><td style="font-weight:600;">Universitas Andalas</td></tr>
                        <tr><td style="color:#636e72;padding:.3rem 0;">Kelompok</td><td style="font-weight:600;">Kelompok 5</td></tr>
                    </table>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background:#e8f5e9;border-radius:var(--radius-md);padding:1.25rem;">
                    <h6 class="fw-bold" style="color:#00695c;margin-bottom:.75rem;">
                        <i class="fas fa-tools me-2"></i>Teknologi yang Digunakan
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php
                        $techs = ['PHP', 'MySQL', 'Bootstrap 5', 'jQuery', 'DataTables', 'jsPDF', 'Font Awesome'];
                        foreach ($techs as $tech):
                        ?>
                        <span class="badge" style="background:white;color:#00695c;border:1px solid #c8e6c9;font-size:.78rem;font-weight:600;">
                            <?= $tech; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
