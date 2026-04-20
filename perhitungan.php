<?php
$page_title = 'Perhitungan WP - SPK RDBI';
require_once 'db.php';
require_once 'header.php';

$stmt = $pdo->query("
    SELECT a.*, COUNT(n.id) as jumlah_nilai
    FROM alternatif a
    LEFT JOIN nilai n ON a.id = n.alternatif_id
    GROUP BY a.id
    HAVING jumlah_nilai = (SELECT COUNT(*) FROM kriteria)
    ORDER BY a.nama_alternatif
");
$alternatif_list = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id");
$kriteria_list = $stmt->fetchAll();

$jumlah_diterima = $_POST['jumlah_diterima'] ?? 0;

$matriks = [];
$stmtNilai = $pdo->query("SELECT * FROM nilai");
while ($row = $stmtNilai->fetch()) {
    $matriks[$row['alternatif_id']][$row['kriteria_id']] = $row['nilai'];
}
?>

<div class="page-header">
    <h2><i class="fas fa-calculator"></i>Perhitungan Weighted Product</h2>
</div>

<?php if (count($alternatif_list) == 0): ?>
    <div class="alert alert-warning" role="alert">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Perhatian:</strong> Belum ada alternatif dengan nilai lengkap untuk semua kriteria.
        Silakan lengkapi data di menu <a href="alternatif.php" class="fw-bold">Kelola Alternatif</a>.
    </div>

<?php else: ?>

    <!-- Control Panel -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-sliders-h" style="color:#6c5ce7;"></i>
            <h5>Pengaturan Perhitungan</h5>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="jumlah_diterima" class="form-label">
                        Jumlah Alternatif Diterima (Top N)
                    </label>
                    <input type="number" class="form-control" id="jumlah_diterima" name="jumlah_diterima"
                           value="<?php echo $jumlah_diterima; ?>"
                           min="0" max="<?php echo count($alternatif_list); ?>" required>
                    <div class="form-text">Total alternatif tersedia: <strong><?php echo count($alternatif_list); ?></strong></div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sync"></i>Perbarui Ranking
                    </button>
                </div>
                <div class="col-auto ms-auto">
                    <button type="button" class="btn btn-success" onclick="exportCSV()">
                        <i class="fas fa-file-csv"></i>Export CSV
                    </button>
                    <button type="button" class="btn btn-danger ms-1" onclick="exportPDF()">
                        <i class="fas fa-file-pdf"></i>Export PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php
    // ==== STEP 1: Normalisasi Bobot ====
    $total_bobot = 0;
    foreach ($kriteria_list as $k) $total_bobot += $k['bobot'];
    $bobot_ternormalisasi = [];
    ?>

    <!-- Step 1 -->
    <div class="card">
        <div class="card-header card-header-purple">
            <i class="fas fa-balance-scale"></i>
            <h5>Step 1: Bobot Ternormalisasi</h5>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kriteria</th>
                            <th>Tipe</th>
                            <th>Bobot Asli</th>
                            <th>Bobot Ternormalisasi (W)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kriteria_list as $k):
                            $w_j = ($total_bobot > 0) ? ($k['bobot'] / $total_bobot) : 0;
                            $bobot_ternormalisasi[$k['id']] = $w_j;
                        ?>
                        <tr>
                            <td class="fw-500"><?php echo htmlspecialchars($k['nama_kriteria']); ?></td>
                            <td><span class="badge bg-<?php echo $k['tipe'] == 'benefit' ? 'success' : 'warning'; ?>"><?php echo ucfirst($k['tipe']); ?></span></td>
                            <td><?php echo number_format($k['bobot'], 2); ?></td>
                            <td class="fw-bold text-primary"><?php echo number_format($w_j, 4); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Step 2 -->
    <div class="card">
        <div class="card-header card-header-purple">
            <i class="fas fa-table"></i>
            <h5>Step 2: Matriks Keputusan (X)</h5>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Alternatif</th>
                            <th>NIM</th>
                            <?php foreach ($kriteria_list as $k): ?>
                                <th><?php echo htmlspecialchars($k['nama_kriteria']); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alternatif_list as $alt): ?>
                        <tr>
                            <td class="fw-bold"><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                            <td><?php echo htmlspecialchars($alt['nim']); ?></td>
                            <?php foreach ($kriteria_list as $k): ?>
                                <td class="text-center">
                                    <?php echo isset($matriks[$alt['id']][$k['id']])
                                        ? floatval($matriks[$alt['id']][$k['id']])
                                        : '—'; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
    // ==== STEP 3: Vektor S ====
    $vektor_s = [];
    $rumus_s  = [];

    foreach ($alternatif_list as $alt) {
        $s = 1;
        $rumus = [];
        foreach ($kriteria_list as $k) {
            $nilai = isset($matriks[$alt['id']][$k['id']]) ? floatval($matriks[$alt['id']][$k['id']]) : 1;
            $w = $bobot_ternormalisasi[$k['id']];
            $pangkat = ($k['tipe'] == 'cost') ? -$w : $w;
            $tanda   = ($k['tipe'] == 'cost') ? '−' : '';
            $s *= pow($nilai, $pangkat);
            $rumus[] = "({$nilai}<sup>{$tanda}" . number_format($w, 4) . "</sup>)";
        }
        $vektor_s[$alt['id']] = $s;
        $rumus_s[$alt['id']]  = implode(' &times; ', $rumus);
    }
    ?>

    <!-- Step 3 -->
    <div class="card">
        <div class="card-header card-header-purple">
            <i class="fas fa-calculator"></i>
            <h5>Step 3: Perhitungan Vektor S</h5>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Alternatif</th>
                            <th>Proses Perhitungan (Rumus S)</th>
                            <th class="text-center">Nilai S<sub>i</sub></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alternatif_list as $alt): ?>
                        <tr>
                            <td class="fw-bold"><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                            <td class="text-muted" style="font-size:.8rem;"><?php echo $rumus_s[$alt['id']]; ?></td>
                            <td class="text-center fw-bold text-primary"><?php echo number_format($vektor_s[$alt['id']], 6); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
    // ==== STEP 4: Vektor V ====
    $total_s  = array_sum($vektor_s);
    $vektor_v = [];
    foreach ($alternatif_list as $alt) {
        $vektor_v[$alt['id']] = ($total_s > 0) ? ($vektor_s[$alt['id']] / $total_s) : 0;
    }
    ?>

    <!-- Step 4 -->
    <div class="card">
        <div class="card-header card-header-purple">
            <i class="fas fa-chart-bar"></i>
            <h5>Step 4: Perhitungan Vektor V</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info mb-3" style="font-size:.875rem;">
                <i class="fas fa-info-circle"></i>
                Total Seluruh Vektor S (&sum;S) = <strong><?php echo number_format($total_s, 6); ?></strong>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Alternatif</th>
                            <th class="text-center">Nilai Vektor S</th>
                            <th class="text-center">Nilai Vektor V (S<sub>i</sub> / &sum;S)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alternatif_list as $alt): ?>
                        <tr>
                            <td class="fw-bold"><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                            <td class="text-center"><?php echo number_format($vektor_s[$alt['id']], 6); ?></td>
                            <td class="text-center fw-bold text-success"><?php echo number_format($vektor_v[$alt['id']], 6); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
    // ==== STEP 5: Ranking ====
    $ranking = [];
    foreach ($alternatif_list as $alt) {
        $ranking[] = [
            'nama' => $alt['nama_alternatif'],
            'nim'  => $alt['nim'],
            's'    => $vektor_s[$alt['id']],
            'v'    => $vektor_v[$alt['id']],
        ];
    }
    usort($ranking, fn($a, $b) => $b['v'] <=> $a['v']);
    ?>

    <!-- Step 5: Ranking -->
    <div class="card">
        <div class="card-header card-header-success">
            <i class="fas fa-trophy"></i>
            <h5>Step 5: Ranking Final</h5>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead style="background:linear-gradient(135deg,#00b894,#00cec9);color:white;">
                        <tr class="text-center">
                            <th>Rank</th>
                            <th>Nama Alternatif</th>
                            <th>NIM</th>
                            <th>Nilai V</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rank = 1;
                        foreach ($ranking as $r):
                            $diterima = ($jumlah_diterima > 0 && $rank <= $jumlah_diterima);
                        ?>
                        <tr class="<?php echo $diterima ? '' : ''; ?>"
                            style="<?php echo $diterima ? 'background:rgba(0,184,148,.06);' : ''; ?>">
                            <td class="text-center fw-bold">
                                <?php if ($rank === 1): ?>
                                    <span style="color:#f9ca24;font-size:1.2rem;">🥇</span>
                                <?php elseif ($rank === 2): ?>
                                    <span style="color:#b2bec3;font-size:1.2rem;">🥈</span>
                                <?php elseif ($rank === 3): ?>
                                    <span style="color:#cd7f32;font-size:1.2rem;">🥉</span>
                                <?php else: ?>
                                    #<?php echo $rank; ?>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($r['nama']); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($r['nim']); ?></td>
                            <td class="text-center fw-bold text-primary"><?php echo number_format($r['v'], 6); ?></td>
                            <td class="text-center">
                                <?php if ($diterima): ?>
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Diterima</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Diterima</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php $rank++; endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    const rankingData    = <?php echo json_encode($ranking); ?>;
    const jumlahDiterima = <?php echo $jumlah_diterima; ?>;

    function exportCSV() {
        let csv = 'Rank,Nama Alternatif,NIM,Nilai S,Nilai V,Keterangan\n';
        rankingData.forEach((r, i) => {
            const rank = i + 1;
            const ket  = (jumlahDiterima > 0 && rank <= jumlahDiterima) ? 'Diterima' : 'Tidak Diterima';
            csv += `${rank},"${r.nama}",${r.nim},${r.s.toFixed(6)},${r.v.toFixed(6)},${ket}\n`;
        });
        const blob = new Blob([csv], { type: 'text/csv' });
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href     = url;
        a.download = 'ranking_spk_rdbi.csv';
        a.click();
    }

    function exportPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.setFontSize(13);
        doc.text('Hasil Ranking SPK RDBI — Metode Weighted Product', 105, 15, { align: 'center' });
        const tableData = rankingData.map((r, i) => [
            i + 1, r.nama, r.nim, r.v.toFixed(6),
            (jumlahDiterima > 0 && (i + 1) <= jumlahDiterima) ? 'Diterima' : 'Tidak Diterima'
        ]);
        doc.autoTable({
            startY: 25,
            head: [['Rank', 'Nama', 'NIM', 'Nilai V', 'Keterangan']],
            body: tableData,
            headStyles: { fillColor: [72, 52, 212] }
        });
        doc.save('ranking_spk_rdbi.pdf');
    }
    </script>

<?php endif; ?>

<?php require_once 'footer.php'; ?>