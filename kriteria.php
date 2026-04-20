<?php
$page_title = 'Kelola Kriteria - SPK RDBI';
require_once 'db.php';
require_once 'header.php';

$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id ASC");
$kriteria_list = $stmt->fetchAll();
?>

<div class="page-header">
    <h2><i class="fas fa-list-check"></i>Kelola Kriteria</h2>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus"></i>Tambah Kriteria
    </button>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-edit" style="color:#6c5ce7;"></i>
        <div>
            <h5 style="margin:0;">Atur Nama, Tipe &amp; Bobot</h5>
            <small class="text-muted" style="font-size:.78rem;">Gunakan titik (.) untuk desimal. Contoh: <code>0.25</code></small>
        </div>
    </div>
    <div class="card-body">
        <form action="proses_kriteria.php" method="POST" id="formKriteria">
            <input type="hidden" name="action" value="update_all">
            <div class="table-responsive">
                <table class="table table-bordered align-middle table-purple">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="35%">Nama Kriteria</th>
                            <th width="20%">Tipe</th>
                            <th width="18%">Bobot (0–1)</th>
                            <th class="text-center" width="10%">%</th>
                            <th class="text-center" width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kriteria_list as $k): ?>
                        <tr>
                            <td class="text-center fw-bold"><?= $no++; ?></td>
                            <td>
                                <input type="hidden" name="id[]" value="<?= $k['id']; ?>">
                                <input type="text" name="nama_kriteria[]" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($k['nama_kriteria']); ?>" required>
                            </td>
                            <td>
                                <select name="tipe[]" class="form-select form-select-sm">
                                    <option value="benefit" <?= $k['tipe'] == 'benefit' ? 'selected' : ''; ?>>Benefit</option>
                                    <option value="cost"    <?= $k['tipe'] == 'cost'    ? 'selected' : ''; ?>>Cost</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" max="1"
                                       class="form-control form-control-sm bobot-input"
                                       name="bobot[]" value="<?= $k['bobot']; ?>" required>
                            </td>
                            <td class="text-center">
                                <span class="percentage-display fw-bold text-primary" style="font-size:.9rem;">
                                    <?= number_format($k['bobot'] * 100, 0); ?>%
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="proses_kriteria.php?delete_id=<?= $k['id']; ?>"
                                   class="btn btn-outline-danger btn-sm btn-kriteria-hapus"
                                   data-nama="<?= htmlspecialchars($k['nama_kriteria']); ?>">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8f9fa;font-weight:700;">
                            <td colspan="3" class="text-end" style="font-size:.875rem;color:#636e72;">Total Bobot:</td>
                            <td class="text-center">
                                <span id="totalBobot" style="font-size:1.05rem;font-weight:800;color:#4834d4;">0.00</span>
                            </td>
                            <td class="text-center">
                                <span id="totalPercentage" style="font-size:.9rem;color:#4834d4;">0%</span>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Warning bobot -->
            <div id="warningBobot" class="alert alert-warning d-none" role="alert" style="margin-top:1rem;">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Total bobot harus sama dengan 1. Tombol simpan dinonaktifkan.</span>
            </div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary" id="btnSimpan">
                    <i class="fas fa-save"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Kriteria -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_kriteria.php" method="POST">
                <input type="hidden" name="action" value="add_new">
                <div class="modal-header modal-purple">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Tambah Kriteria Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:1.5rem;">
                    <div class="mb-3">
                        <label class="form-label">Nama Kriteria</label>
                        <input type="text" name="nama_baru" class="form-control"
                               placeholder="Contoh: Tes Skill" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe Kriteria</label>
                        <select name="tipe_baru" class="form-select">
                            <option value="benefit">Benefit — semakin tinggi semakin baik</option>
                            <option value="cost">Cost — semakin rendah semakin baik</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i>Tambahkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
function hitungTotal() {
    let total = 0;
    $('.bobot-input').each(function () {
        const n = parseFloat($(this).val()) || 0;
        total += n;
        $(this).closest('tr').find('.percentage-display').text(Math.round(n * 100) + '%');
    });
    $('#totalBobot').text(total.toFixed(2));
    $('#totalPercentage').text(Math.round(total * 100) + '%');

    if (Math.abs(total - 1.0) < 0.001) {
        $('#warningBobot').addClass('d-none');
        $('#btnSimpan').prop('disabled', false).removeClass('opacity-50');
        $('#totalBobot').css('color', '#00b894');
    } else {
        $('#warningBobot').removeClass('d-none');
        $('#btnSimpan').prop('disabled', true).addClass('opacity-50');
        $('#totalBobot').css('color', '#d63031');
    }
}

$(document).ready(function () {
    hitungTotal();
    $('.bobot-input').on('input', function () { hitungTotal(); });

    // Custom confirm for delete kriteria link
    $(document).on('click', '.btn-kriteria-hapus', function (e) {
        e.preventDefault();
        const href = $(this).attr('href');
        const nama = $(this).data('nama');
        showConfirmModal(
            'Hapus Kriteria "' + nama + '"?',
            'Semua nilai terkait kriteria ini akan ikut terhapus.',
            function () { window.location.href = href; }
        );
    });
});
</script>

<?php require_once 'footer.php'; ?>