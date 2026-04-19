<?php ob_start(); ?>
<div class="card">
    <h2 style="margin-bottom:20px">Riwayat Transaksi</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><?= $t['invoice_number'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['transaction_date'])) ?></td>
                        <td><?= $t['cashier_name'] ?></td>
                        <td><?= $t['customer_name'] ?? 'Umum' ?></td>
                        <td><?= formatRupiah($t['total']) ?></td>
                        <td>
                            <button onclick="reprintReceipt(<?= $t['id'] ?>, this)" class="btn btn-sm btn-success">
                                <i class="fas fa-print"></i> Cetak Ulang
                            </button>
                            <a href="<?= url('transactions/detail/' . $t['id']) ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function reprintReceipt(transactionId, btnElement) {
        // Gunakan confirm toast
        confirmToast('Cetak ulang struk untuk transaksi ini?', function() {
            // User klik "Ya"

            // Save original button state
            const originalHTML = btnElement.innerHTML;
            btnElement.disabled = true;
            btnElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Printing...';

            // Show info toast
            showInfo('📄 Sedang mencetak struk...');

            $.ajax({
                url: 'index.php?url=transactions/reprint/' + transactionId,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        showSuccess('✓ Struk berhasil dicetak!');
                    } else {
                        showError('✕ ' + res.message);
                    }
                },
                error: function(xhr, status, error) {
                    showError('✕ Error: Tidak dapat mencetak struk!');
                    console.error('Reprint error:', xhr.responseText);
                },
                complete: function() {
                    // Restore button
                    btnElement.disabled = false;
                    btnElement.innerHTML = originalHTML;
                }
            });

        }, function() {
            // User klik "Tidak" - do nothing
            showInfo('Cetak dibatalkan');
        });
    }
</script>

<?php
$content = ob_get_clean();
$title = 'Riwayat Transaksi';
include APP_PATH . 'Views/layouts/app.php';
?>