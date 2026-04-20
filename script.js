/**
 * Custom JavaScript for SPK RDBI
 * Modern sidebar + custom toast notifications
 */

/* ============================================
   1. SIDEBAR TOGGLE (Mobile)
   ============================================ */
(function () {
    const sidebar  = document.getElementById('sidebar');
    const toggle   = document.getElementById('sidebarToggle');
    const overlay  = document.getElementById('sidebarOverlay');

    if (!sidebar || !toggle) return;

    function openSidebar() {
        sidebar.classList.add('sidebar-open');
        overlay.classList.add('sidebar-open');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('sidebar-open');
        document.body.style.overflow = '';
    }

    toggle.addEventListener('click', () => {
        sidebar.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
    });

    overlay.addEventListener('click', closeSidebar);
})();


/* ============================================
   2. CUSTOM TOAST NOTIFICATIONS
   ============================================ */
const ToastIcons = {
    success: '<i class="fas fa-check-circle"></i>',
    danger:  '<i class="fas fa-times-circle"></i>',
    warning: '<i class="fas fa-exclamation-triangle"></i>',
    info:    '<i class="fas fa-info-circle"></i>',
};

/**
 * Show a custom toast.
 * @param {string} type    - 'success' | 'danger' | 'warning' | 'info'
 * @param {string} title   - Bold heading
 * @param {string} message - Body text
 * @param {number} duration- Auto-dismiss in ms (default 5000)
 */
function showToast(type = 'info', title = '', message = '', duration = 5000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast-custom toast-${type}`;
    toast.innerHTML = `
        <div class="toast-icon">${ToastIcons[type] || ToastIcons.info}</div>
        <div class="toast-body-custom">
            ${title ? `<div class="toast-title-custom">${title}</div>` : ''}
            ${message ? `<div class="toast-msg-custom">${message}</div>` : ''}
        </div>
        <button class="toast-close" aria-label="Tutup">&times;</button>
    `;

    container.appendChild(toast);

    // Close button
    toast.querySelector('.toast-close').addEventListener('click', () => dismissToast(toast));

    // Auto dismiss
    const timer = setTimeout(() => dismissToast(toast), duration);
    toast._timer = timer;
}

function dismissToast(toast) {
    clearTimeout(toast._timer);
    toast.classList.add('toast-hiding');
    toast.addEventListener('animationend', () => toast.remove(), { once: true });
}

// Show initial toast from PHP (set in header.php)
document.addEventListener('DOMContentLoaded', function () {
    if (window.__initialToast) {
        const { type, title, text } = window.__initialToast;
        setTimeout(() => showToast(type, title, text), 200);
    }
});


/* ============================================
   3. CONFIRM DELETE (Custom dialog using native confirm)
      Note: confirmaciones usan el modal bootstrap en lugar de alert
   ============================================ */
$(document).on('click', '.btn-hapus', function (e) {
    e.preventDefault();
    const btn  = $(this);
    const nama = btn.data('nama') || 'data ini';
    const id   = btn.data('id');
    const action = btn.data('action') || null;
    const href   = btn.attr('href') || null;

    // Use custom confirm modal
    showConfirmModal(`Hapus "${nama}"?`, `Data yang dihapus tidak dapat dikembalikan.`, function () {
        if (href) {
            window.location.href = href;
        } else if (id) {
            const form = $('<form>', { method: 'POST', action: 'proses_alternatif.php' });
            form.append($('<input>', { type: 'hidden', name: 'action', value: 'delete' }));
            form.append($('<input>', { type: 'hidden', name: 'id', value: id }));
            $('body').append(form);
            form.submit();
        }
    });
});


/* ============================================
   4. CONFIRM MODAL (replaces browser confirm())
   ============================================ */
(function buildConfirmModal() {
    const html = `
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">
          <div class="modal-header" style="background:linear-gradient(135deg,#d63031,#e84393);color:white;border:none;">
            <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i><span id="confirmModalTitle">Konfirmasi</span></h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center py-3">
            <p id="confirmModalBody" class="mb-0" style="font-size:.9rem;color:#636e72;"></p>
          </div>
          <div class="modal-footer justify-content-center border-0 pt-0">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-danger btn-sm" id="confirmModalOk">Ya, Hapus</button>
          </div>
        </div>
      </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', html);
})();

let _confirmCallback = null;

function showConfirmModal(title, body, callback) {
    document.getElementById('confirmModalTitle').textContent = title;
    document.getElementById('confirmModalBody').textContent  = body;
    _confirmCallback = callback;

    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    modal.show();
}

$(document).on('click', '#confirmModalOk', function () {
    bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();
    if (typeof _confirmCallback === 'function') _confirmCallback();
});


/* ============================================
   5. NUMBER INPUT CLAMP
   ============================================ */
$(document).on('input', 'input[type="number"][min][max]', function () {
    let val = parseFloat($(this).val());
    let min = parseFloat($(this).attr('min'));
    let max = parseFloat($(this).attr('max'));
    if (isNaN(val)) return;
    if (val < min) $(this).val(min);
    if (val > max) $(this).val(max);
});


/* ============================================
   6. DATATABLES DEFAULTS (Bahasa Indonesia)
   ============================================ */
$(document).ready(function () {
    if ($.fn.DataTable) {
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                sEmptyTable:     'Tidak ada data yang tersedia',
                sInfo:           'Menampilkan _START_ – _END_ dari _TOTAL_ entri',
                sInfoEmpty:      'Menampilkan 0 – 0 dari 0 entri',
                sInfoFiltered:   '(disaring dari _MAX_ total entri)',
                sLengthMenu:     'Tampilkan _MENU_ entri',
                sLoadingRecords: 'Memuat...',
                sProcessing:     'Sedang memproses...',
                sSearch:         'Cari:',
                sZeroRecords:    'Tidak ditemukan data yang sesuai',
                oPaginate: {
                    sFirst:    'Pertama',
                    sLast:     'Terakhir',
                    sNext:     'Selanjutnya',
                    sPrevious: 'Sebelumnya'
                }
            },
            pageLength: 10,
            responsive: true
        });
    }
});


/* ============================================
   7. TOOLTIP INIT
   ============================================ */
document.addEventListener('DOMContentLoaded', function () {
    var tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(function (el) { new bootstrap.Tooltip(el); });
});


/* ============================================
   8. HELPER FUNCTIONS
   ============================================ */
function formatNumber(num, decimals = 2) {
    return parseFloat(num).toFixed(decimals);
}

function printElement(elementId) {
    const el = document.getElementById(elementId);
    if (!el) return;
    const orig = document.body.innerHTML;
    document.body.innerHTML = el.innerHTML;
    window.print();
    document.body.innerHTML = orig;
    location.reload();
}

$(document).on('click', '.scroll-to-top', function () {
    $('html, body').animate({ scrollTop: 0 }, 'slow');
    return false;
});