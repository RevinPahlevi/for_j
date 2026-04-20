<?php
$page_title = 'Kelola Alternatif - SPK RDBI';
require_once 'db.php';
require_once 'header.php';

// Ambil semua alternatif
$stmt = $pdo->query("SELECT * FROM alternatif ORDER BY created_at DESC");
$alternatif_list = $stmt->fetchAll();

// Ambil semua kriteria untuk input nilai
$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id");
$kriteria_list = $stmt->fetchAll();
?>

<div class="page-header">
    <h2><i class="fas fa-users"></i>Kelola Alternatif</h2>
</div>

<!-- Card Tambah Alternatif -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-plus-circle" style="color:#6c5ce7;"></i>
        <h5>Tambah Alternatif Baru</h5>
    </div>
    <div class="card-body">
        <form action="proses_alternatif.php" method="POST" class="row g-3">
            <input type="hidden" name="action" value="add">
            <div class="col-md-5">
                <label for="nama_alternatif" class="form-label">Nama Alternatif <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_alternatif" name="nama_alternatif"
                       placeholder="Contoh: Budi Santoso" required>
            </div>
            <div class="col-md-4">
                <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                <input type="text" class="form-control nim-input" id="nim" name="nim"
                       placeholder="Contoh: 2411521001"
                       maxlength="10"
                       pattern="\d{1,10}"
                       title="NIM hanya boleh berisi angka, maksimal 10 digit"
                       inputmode="numeric"
                       required>
                <div class="form-text">Hanya angka, maks. 10 digit.</div>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-plus"></i>Tambah
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Card Daftar Alternatif -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-table" style="color:#6c5ce7;"></i>
        <h5>Daftar Alternatif</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tableAlternatif" class="table table-hover table-purple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alternatif</th>
                        <th>NIM</th>
                        <th>Tanggal Ditambahkan</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($alternatif_list as $alt):
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td class="fw-500"><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                        <td><span class="badge" style="background:var(--primary-soft);color:var(--primary);font-weight:600;"><?php echo htmlspecialchars($alt['nim']); ?></span></td>
                        <td><small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($alt['created_at'])); ?></small></td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <button class="btn btn-warning btn-sm btn-edit"
                                        data-id="<?php echo $alt['id']; ?>"
                                        data-nama="<?php echo htmlspecialchars($alt['nama_alternatif']); ?>"
                                        data-nim="<?php echo htmlspecialchars($alt['nim']); ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-info btn-sm btn-nilai"
                                        data-id="<?php echo $alt['id']; ?>"
                                        data-nama="<?php echo htmlspecialchars($alt['nama_alternatif']); ?>">
                                    <i class="fas fa-star"></i> Nilai
                                </button>
                                <button class="btn btn-danger btn-sm btn-hapus-alt"
                                        data-id="<?php echo $alt['id']; ?>"
                                        data-nama="<?php echo htmlspecialchars($alt['nama_alternatif']); ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_alternatif.php" method="POST">
                <div class="modal-header modal-warning">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Alternatif</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:1.5rem;">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label">Nama Alternatif <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama" name="nama_alternatif" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nim" class="form-label">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control nim-input" id="edit_nim" name="nim"
                               maxlength="10"
                               pattern="\d{1,10}"
                               title="NIM hanya boleh berisi angka, maksimal 10 digit"
                               inputmode="numeric"
                               required>
                        <div class="form-text">Hanya angka, maks. 10 digit.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Input Nilai -->
<div class="modal fade" id="modalNilai" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="proses_nilai.php" method="POST" id="formNilai">
                <div class="modal-header modal-info">
                    <h5 class="modal-title">
                        <i class="fas fa-star me-2"></i>Input Nilai — <span id="nilai_nama_alternatif"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:1.5rem;">
                    <input type="hidden" name="alternatif_id" id="nilai_alternatif_id">
                    <p class="text-muted" style="font-size:.85rem;">Masukkan nilai untuk setiap kriteria (skala bebas sesuai satuan kriteria).</p>
                    <div id="nilaiInputContainer">
                        <?php foreach ($kriteria_list as $k): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size:.875rem;">
                                <?php echo htmlspecialchars($k['nama_kriteria']); ?>
                                <span class="badge ms-2 bg-<?php echo $k['tipe'] == 'benefit' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($k['tipe']); ?>
                                </span>
                            </label>
                            <input type="number"
                                   name="nilai[<?= $k['id']; ?>]"
                                   class="form-control nilai-input"
                                   data-kriteria-id="<?= $k['id']; ?>"
                                   step="any"
                                   min="0"
                                   placeholder="Masukkan nilai (contoh: 3.75)"
                                   required>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info"><i class="fas fa-save"></i>Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {

    // DataTable
    if ($.fn.DataTable) {
        $('#tableAlternatif').DataTable();
    }

    // Edit
    $('.btn-edit').on('click', function () {
        $('#edit_id').val($(this).data('id'));
        $('#edit_nama').val($(this).data('nama'));
        $('#edit_nim').val($(this).data('nim'));
        $('#modalEdit').modal('show');
    });

    // Input Nilai
    $('.btn-nilai').on('click', function () {
        const id   = $(this).data('id');
        const nama = $(this).data('nama');
        $('#nilai_alternatif_id').val(id);
        $('#nilai_nama_alternatif').text(nama);

        $.ajax({
            url: 'proses_nilai.php',
            method: 'GET',
            data: { action: 'get', alternatif_id: id },
            dataType: 'json',
            success: function (data) {
                $('.nilai-input').val('');
                if (data.length > 0) {
                    data.forEach(function (item) {
                        $('.nilai-input[data-kriteria-id="' + item.kriteria_id + '"]').val(item.nilai);
                    });
                }
            }
        });

        $('#modalNilai').modal('show');
    });

    // Hapus — custom confirm modal
    $('.btn-hapus-alt').on('click', function () {
        const id   = $(this).data('id');
        const nama = $(this).data('nama');

        showConfirmModal(
            'Hapus "' + nama + '"?',
            'Data alternatif dan semua nilainya akan dihapus permanen.',
            function () {
                const form = $('<form>', { method: 'POST', action: 'proses_alternatif.php' });
                form.append($('<input>', { type: 'hidden', name: 'action', value: 'delete' }));
                form.append($('<input>', { type: 'hidden', name: 'id', value: id }));
                $('body').append(form);
                form.submit();
            }
        );
    });
});

// NIM: only digits allowed
document.querySelectorAll('.nim-input').forEach(function (input) {
    input.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });
    input.addEventListener('keypress', function (e) {
        if (!/[0-9]/.test(e.key)) e.preventDefault();
    });
    input.addEventListener('paste', function (e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text');
        this.value = (this.value + text.replace(/\D/g, '')).slice(0, 10);
    });
});
</script>

<?php require_once 'footer.php'; ?>