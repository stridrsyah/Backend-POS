// ========================================
// TOAST NOTIFICATION FUNCTIONS - ELEGANT THEME
// ========================================

function showToast(message, type) {
    type = type || 'success';

    // Tema Elegan - Warna Soft & Konsisten
    const config = {
        'success': {
            icon: '<i class="fas fa-check-circle"></i>',
            bg: '#10b981',      // Hijau soft
            border: '#059669',
            iconColor: '#ffffff'
        },
        'error': {
            icon: '<i class="fas fa-times-circle"></i>',
            bg: '#ef4444',      // Merah soft
            border: '#dc2626',
            iconColor: '#ffffff'
        },
        'warning': {
            icon: '<i class="fas fa-exclamation-circle"></i>',
            bg: '#f59e0b',      // Oranye soft
            border: '#d97706',
            iconColor: '#ffffff'
        },
        'info': {
            icon: '<i class="fas fa-info-circle"></i>',
            bg: '#3b82f6',      // Biru soft
            border: '#2563eb',
            iconColor: '#ffffff'
        }
    };

    const settings = config[type] || config['info'];

    if (typeof Toastify !== 'undefined') {
        Toastify({
            text: `
                <div style="display:flex;align-items:center;gap:12px;width:100%">
                    <div style="font-size:20px;color:${settings.iconColor};flex-shrink:0">${settings.icon}</div>
                    <div style="flex:1;font-size:14px;line-height:1.5;padding-right:8px">${message}</div>
                </div>
            `,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: settings.bg,
            style: {
                background: settings.bg,
                color: '#ffffff',
                borderRadius: "8px",
                border: `2px solid ${settings.border}`,
                padding: "14px 18px 14px 18px",
                fontSize: "14px",
                fontWeight: "500",
                boxShadow: "0 4px 12px rgba(0,0,0,0.15)",
                minWidth: "320px",
                maxWidth: "450px",
                fontFamily: "'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif",
                display: "flex",
                alignItems: "center",
                gap: "8px"
            },
            stopOnFocus: true,
            close: true,
            className: "custom-toast",
            escapeMarkup: false,
            onClick: function () { }
        }).showToast();
    } else {
        console.warn('Toastify not loaded, message: ' + message);
    }
}

function showSuccess(message) {
    showToast(message, 'success');
}

function showError(message) {
    showToast(message, 'error');
}

function showWarning(message) {
    showToast(message, 'warning');
}

function showInfo(message) {
    showToast(message, 'info');
}

// ========================================
// CUSTOM CONFIRM DIALOG - ELEGANT THEME
// ========================================

function confirmToast(message, onConfirm, onCancel) {
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9998;
        display: flex;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(2px);
    `;

    const modal = document.createElement('div');
    modal.style.cssText = `
        background: #ffffff;
        border-radius: 12px;
        padding: 28px;
        max-width: 420px;
        width: 90%;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        z-index: 9999;
        animation: modalSlideIn 0.25s ease-out;
    `;

    modal.innerHTML = `
        <style>
            @keyframes modalSlideIn {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .confirm-btn {
                transition: all 0.2s ease;
            }
            .confirm-btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            }
            .confirm-btn:active {
                transform: translateY(0);
            }
        </style>
        <div>
            <div style="display:flex;align-items:flex-start;gap:16px;margin-bottom:24px">
                <div style="font-size:28px;color:#6366f1;line-height:1;margin-top:2px">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div style="flex:1">
                    <h3 style="margin:0 0 8px 0;font-size:18px;font-weight:600;color:#1f2937">Konfirmasi</h3>
                    <p style="margin:0;font-size:14px;color:#6b7280;line-height:1.5">${message}</p>
                </div>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end">
                <button id="confirmNo" class="confirm-btn" style="background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;padding:10px 24px;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer">
                    Batal
                </button>
                <button id="confirmYes" class="confirm-btn" style="background:#6366f1;color:#ffffff;border:1px solid #6366f1;padding:10px 24px;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer">
                    <i class="fas fa-check" style="margin-right:6px"></i>Ya, Lanjutkan
                </button>
            </div>
        </div>
    `;

    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    const btnYes = modal.querySelector('#confirmYes');
    const btnNo = modal.querySelector('#confirmNo');

    btnYes.onclick = function () {
        overlay.style.animation = 'fadeOut 0.2s ease';
        setTimeout(() => {
            document.body.removeChild(overlay);
            if (onConfirm) onConfirm();
        }, 150);
    };

    btnNo.onclick = function () {
        overlay.style.animation = 'fadeOut 0.2s ease';
        setTimeout(() => {
            document.body.removeChild(overlay);
            if (onCancel) onCancel();
        }, 150);
    };

    overlay.onclick = function (e) {
        if (e.target === overlay) {
            overlay.style.animation = 'fadeOut 0.2s ease';
            setTimeout(() => {
                document.body.removeChild(overlay);
                if (onCancel) onCancel();
            }, 150);
        }
    };
}

// ========================================
// HELPER FUNCTIONS
// ========================================

function formatRupiah(angka) {
    const number = parseFloat(angka) || 0;
    return 'Rp ' + number.toFixed(0).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
}

function unformatRupiah(rupiah) {
    return parseFloat(rupiah.replace(/[^0-9]/g, '')) || 0;
}

// ========================================
// JQUERY FUNCTIONS
// ========================================

// Tunggu jQuery & DOM ready
if (typeof jQuery !== 'undefined') {
    jQuery(document).ready(function ($) {

        // Auto dismiss alerts after 3 seconds
        setTimeout(function () {
            $('.alert').fadeOut();
        }, 3000);

        // Auto select on focus for number inputs
        $('input[type="number"]').on('focus', function () {
            $(this).select();
        });

        // Confirm delete dengan toast
        $(document).on('click', 'a[href*="delete"]', function (e) {
            e.preventDefault();
            const deleteUrl = $(this).attr('href');

            confirmToast('Data yang dihapus tidak dapat dikembalikan. Apakah Anda yakin?', function () {
                window.location.href = deleteUrl;
            }, function () {
                showInfo('Penghapusan dibatalkan');
            });
        });

    });
}