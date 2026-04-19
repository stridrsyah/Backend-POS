<?php
require_once 'core/Controller.php';

class ReportsController extends Controller
{
    public function index()
    {
        checkAccess('reports');
        view('v_reports');
    }

    public function sales()
    {
        checkAccess('reports');
        $startDate = $_GET['start_date'] ?? date('Y-m-d');
        $endDate   = $_GET['end_date']   ?? date('Y-m-d');

        $tm = $this->loadModel('Transaction');
        $pm = $this->loadModel('Product');

        $transactions   = $tm->getSalesByDate($startDate, $endDate);
        $soldBySupplier = $pm->getSoldBySupplier($startDate, $endDate);

        view('v_reports_sales', [
            'transactions'   => $transactions,
            'startDate'      => $startDate,
            'endDate'        => $endDate,
            'totalRevenue'   => array_sum(array_column($transactions, 'total')),
            'soldBySupplier' => $soldBySupplier,
        ]);
    }

    /* ─────────────────────────────────────────────
       EXPORT EXCEL — .xlsx binary valid (semua platform)
    ───────────────────────────────────────────── */
    public function exportExcel()
    {
        checkAccess('reports');
        require_once 'app/Helpers/XlsxWriter.php';

        $startDate = $_GET['start_date'] ?? date('Y-m-d');
        $endDate   = $_GET['end_date']   ?? date('Y-m-d');
        $type      = $_GET['type'] ?? 'transactions';

        $tm = $this->loadModel('Transaction');
        $pm = $this->loadModel('Product');

        $xlsx = new XlsxWriter();

        $period = 'Periode: ' . date('d/m/Y', strtotime($startDate)) . ' s/d ' . date('d/m/Y', strtotime($endDate));
        $printed = 'Dicetak: ' . date('d/m/Y H:i:s');

        if ($type === 'supplier') {
            $data = $pm->getSoldBySupplier($startDate, $endDate);
            $xlsx->addSheet('Per Supplier');

            // Header rows
            $xlsx->addRow([['v' => 'LAPORAN PENJUALAN PER SUPPLIER', 's' => 'header', 'span' => 8]]);
            $xlsx->addRow([['v' => $period, 's' => 'subheader', 'span' => 8]]);
            $xlsx->addRow([['v' => $printed, 's' => 'subheader', 'span' => 8]]);
            $xlsx->addBlankRow();
            $xlsx->addRow([
                ['v' => 'No',              's' => 'header'],
                ['v' => 'Supplier',        's' => 'header'],
                ['v' => 'Nama Produk',     's' => 'header'],
                ['v' => 'Harga Satuan',    's' => 'header'],
                ['v' => 'Qty Terjual',     's' => 'header'],
                ['v' => 'Satuan',          's' => 'header'],
                ['v' => 'Kasir',           's' => 'header'],
                ['v' => 'Total Pendapatan','s' => 'header'],
            ]);

            $no = 1; $grandTotal = 0; $grandQty = 0;
            $currentSupplier = null; $supplierTotal = 0; $supplierQty = 0;

            foreach ($data as $i => $row) {
                if ($currentSupplier !== null && $currentSupplier !== $row['supplier_name']) {
                    $xlsx->addRow([
                        ['v' => '',                        's' => 'subtotal'],
                        ['v' => '',                        's' => 'subtotal'],
                        ['v' => 'Subtotal ' . $currentSupplier, 's' => 'subtotal'],
                        ['v' => '',                        's' => 'subtotal'],
                        ['v' => $supplierQty,              's' => 'subtotal'],
                        ['v' => '',                        's' => 'subtotal'],
                        ['v' => '',                        's' => 'subtotal'],
                        ['v' => $supplierTotal,            's' => 'subtotal'],
                    ]);
                    $supplierTotal = 0; $supplierQty = 0;
                }
                if ($currentSupplier !== $row['supplier_name']) {
                    $xlsx->addRow([['v' => $row['supplier_name'], 's' => 'subheader', 'span' => 8]]);
                    $currentSupplier = $row['supplier_name'];
                }
                $xlsx->addRow([
                    ['v' => $no++,                    's' => 'center'],
                    ['v' => $row['supplier_name'],    's' => 'normal'],
                    ['v' => $row['product_name'],     's' => 'normal'],
                    ['v' => $row['price'],             's' => 'number'],
                    ['v' => $row['total_qty'],         's' => 'center'],
                    ['v' => $row['unit'],              's' => 'center'],
                    ['v' => $row['cashier_name'] ?? '-', 's' => 'normal'],
                    ['v' => $row['total_revenue'],     's' => 'number'],
                ]);
                $supplierTotal += $row['total_revenue']; $supplierQty += $row['total_qty'];
                $grandTotal    += $row['total_revenue']; $grandQty    += $row['total_qty'];

                if ($i === array_key_last($data)) {
                    $xlsx->addRow([
                        ['v' => '', 's' => 'subtotal'], ['v' => '', 's' => 'subtotal'],
                        ['v' => 'Subtotal ' . $currentSupplier, 's' => 'subtotal'],
                        ['v' => '', 's' => 'subtotal'],
                        ['v' => $supplierQty,   's' => 'subtotal'],
                        ['v' => '',             's' => 'subtotal'],
                        ['v' => '',             's' => 'subtotal'],
                        ['v' => $supplierTotal, 's' => 'subtotal'],
                    ]);
                }
            }
            $xlsx->addRow([
                ['v'=>'','s'=>'grandtotal'], ['v'=>'','s'=>'grandtotal'],
                ['v'=>'GRAND TOTAL','s'=>'grandtotal'],
                ['v'=>'','s'=>'grandtotal'],
                ['v'=>$grandQty,'s'=>'grandtotal'],
                ['v'=>'','s'=>'grandtotal'],
                ['v'=>'','s'=>'grandtotal'],
                ['v'=>$grandTotal,'s'=>'grandtotal'],
            ]);
            $xlsx->output('Laporan_Supplier_' . date('Ymd') . '.xlsx');

        } else {
            $data = $tm->getSalesByDate($startDate, $endDate);
            $xlsx->addSheet('Transaksi');

            $xlsx->addRow([['v' => 'LAPORAN PENJUALAN', 's' => 'header', 'span' => 8]]);
            $xlsx->addRow([['v' => $period,  's' => 'subheader', 'span' => 8]]);
            $xlsx->addRow([['v' => $printed, 's' => 'subheader', 'span' => 8]]);
            $xlsx->addBlankRow();
            $xlsx->addRow([
                ['v'=>'No',       's'=>'header'],
                ['v'=>'Invoice',  's'=>'header'],
                ['v'=>'Tanggal',  's'=>'header'],
                ['v'=>'Kasir',    's'=>'header'],
                ['v'=>'Customer', 's'=>'header'],
                ['v'=>'Subtotal', 's'=>'header'],
                ['v'=>'Diskon',   's'=>'header'],
                ['v'=>'Total',    's'=>'header'],
            ]);

            $no = 1; $grandTotal = 0;
            foreach ($data as $t) {
                $xlsx->addRow([
                    ['v' => $no++,                          's' => 'center'],
                    ['v' => $t['invoice_number'],           's' => 'normal'],
                    ['v' => date('d/m/Y H:i', strtotime($t['transaction_date'])), 's' => 'normal'],
                    ['v' => $t['cashier_name'],             's' => 'normal'],
                    ['v' => $t['customer_name'] ?? 'Umum', 's' => 'normal'],
                    ['v' => $t['subtotal'],                 's' => 'number'],
                    ['v' => $t['discount'],                 's' => 'number'],
                    ['v' => $t['total'],                    's' => 'number'],
                ]);
                $grandTotal += $t['total'];
            }
            $xlsx->addRow([
                ['v'=>'','s'=>'grandtotal'], ['v'=>'','s'=>'grandtotal'],
                ['v'=>'','s'=>'grandtotal'], ['v'=>'','s'=>'grandtotal'],
                ['v'=>'','s'=>'grandtotal'], ['v'=>'','s'=>'grandtotal'],
                ['v'=>'TOTAL','s'=>'grandtotal'],
                ['v'=>$grandTotal,'s'=>'grandtotal'],
            ]);
            $xlsx->output('Laporan_Penjualan_' . date('Ymd') . '.xlsx');
        }
        exit;
    }

    /* ─────────────────────────────────────────────
       EXPORT STOK EXCEL
    ───────────────────────────────────────────── */
    public function exportStockExcel()
    {
        checkAccess('reports');
        require_once 'app/Helpers/XlsxWriter.php';

        $products = $this->loadModel('Product')->getAllWithRelations();
        $xlsx = new XlsxWriter();
        $xlsx->addSheet('Stok Produk');

        $xlsx->addRow([['v' => 'LAPORAN STOK PRODUK', 's' => 'header', 'span' => 9]]);
        $xlsx->addRow([['v' => 'Tanggal: ' . date('d/m/Y H:i:s'), 's' => 'subheader', 'span' => 9]]);
        $xlsx->addBlankRow();
        $xlsx->addRow([
            ['v'=>'No','s'=>'header'],
            ['v'=>'Barcode','s'=>'header'],
            ['v'=>'Nama Produk','s'=>'header'],
            ['v'=>'Supplier','s'=>'header'],
            ['v'=>'Kategori','s'=>'header'],
            ['v'=>'Stok','s'=>'header'],
            ['v'=>'Harga Beli','s'=>'header'],
            ['v'=>'Harga Jual','s'=>'header'],
            ['v'=>'Nilai Stok','s'=>'header'],
        ]);

        $no = 1; $totalNilai = 0;
        foreach ($products as $p) {
            $nilai = $p['stock'] * $p['purchase_price'];
            $totalNilai += $nilai;
            $stokStatus = $p['stock'] <= ($p['min_stock'] ?? 5) ? 'highlight' : 'normal';
            $xlsx->addRow([
                ['v' => $no++,                          's' => 'center'],
                ['v' => $p['barcode'] ?? '-',           's' => 'normal'],
                ['v' => $p['name'],                     's' => $stokStatus],
                ['v' => $p['supplier_name'] ?? '-',     's' => 'normal'],
                ['v' => $p['category_name'] ?? '-',     's' => 'normal'],
                ['v' => $p['stock'] . ' ' . $p['unit'], 's' => 'center'],
                ['v' => $p['purchase_price'],            's' => 'number'],
                ['v' => $p['selling_price'],             's' => 'number'],
                ['v' => $nilai,                          's' => 'number'],
            ]);
        }
        $xlsx->addRow([
            ['v'=>'','s'=>'grandtotal'], ['v'=>'','s'=>'grandtotal'],
            ['v'=>'','s'=>'grandtotal'], ['v'=>'','s'=>'grandtotal'],
            ['v'=>'','s'=>'grandtotal'], ['v'=>'','s'=>'grandtotal'],
            ['v'=>'','s'=>'grandtotal'], ['v'=>'TOTAL NILAI STOK','s'=>'grandtotal'],
            ['v'=>$totalNilai,'s'=>'grandtotal'],
        ]);
        $xlsx->output('Laporan_Stok_' . date('Ymd') . '.xlsx');
        exit;
    }

    /* ─────────────────────────────────────────────
       EXPORT PDF
    ───────────────────────────────────────────── */
    public function exportPdf()
    {
        checkAccess('reports');
        $startDate = $_GET['start_date'] ?? date('Y-m-d');
        $endDate   = $_GET['end_date']   ?? date('Y-m-d');
        $type      = $_GET['type'] ?? 'transactions';
        $tm = $this->loadModel('Transaction');
        $pm = $this->loadModel('Product');

        $autoloadPath = __DIR__ . '/../../vendor/autoload.php';
        if (!file_exists($autoloadPath)) {
            die('Library Dompdf belum terinstall. Jalankan: composer require dompdf/dompdf');
        }
        require_once $autoloadPath;
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);
        $html = $this->generatePdfHtml($startDate, $endDate, $type, $tm, $pm);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('Laporan_' . date('Ymd') . '.pdf', ['Attachment' => true]);
        exit;
    }

    private function generatePdfHtml($startDate, $endDate, $type, $tm, $pm)
    {
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>body{font-family:Arial,sans-serif;font-size:11px}
        table{width:100%;border-collapse:collapse;margin-top:15px}
        th,td{border:1px solid #000;padding:6px;text-align:left}
        th{background:#4472C4;color:white;font-weight:bold}
        .header{text-align:center;margin-bottom:20px}.header h1{margin:0;font-size:18px}
        .total-row{background:#FFF2CC;font-weight:bold}
        .grand-total{background:#4472C4;color:white;font-weight:bold}
        .supplier-header{background:#D9E1F2;font-weight:bold}
        .text-right{text-align:right}.text-center{text-align:center}</style>
        </head><body>';

        if ($type === 'supplier') {
            $data = $pm->getSoldBySupplier($startDate, $endDate);
            $html .= '<div class="header"><h1>LAPORAN PENJUALAN PER SUPPLIER</h1>
                <p>Periode: ' . date('d/m/Y', strtotime($startDate)) . ' s/d ' . date('d/m/Y', strtotime($endDate)) . '</p></div>';
            $html .= '<table><thead><tr><th>No</th><th>Supplier</th><th>Produk</th><th>Harga</th><th>Qty</th><th>Satuan</th><th>Kasir</th><th>Total</th></tr></thead><tbody>';
            $no = 1; $grandTotal = 0; $currentSupplier = null; $supplierTotal = 0;
            foreach ($data as $i => $row) {
                if ($currentSupplier !== null && $currentSupplier !== $row['supplier_name']) {
                    $html .= '<tr class="total-row"><td colspan="7" class="text-right">Subtotal ' . htmlspecialchars($currentSupplier) . ':</td><td class="text-right">Rp ' . number_format($supplierTotal, 0, ',', '.') . '</td></tr>';
                    $supplierTotal = 0;
                }
                if ($currentSupplier !== $row['supplier_name']) {
                    $html .= '<tr class="supplier-header"><td colspan="8">' . htmlspecialchars($row['supplier_name']) . '</td></tr>';
                    $currentSupplier = $row['supplier_name'];
                }
                $html .= '<tr><td class="text-center">' . $no++ . '</td><td>' . htmlspecialchars($row['supplier_name']) . '</td><td>' . htmlspecialchars($row['product_name']) . '</td><td class="text-right">Rp ' . number_format($row['price'],0,',','.') . '</td><td class="text-center">' . $row['total_qty'] . '</td><td class="text-center">' . $row['unit'] . '</td><td>' . htmlspecialchars($row['cashier_name'] ?? '-') . '</td><td class="text-right">Rp ' . number_format($row['total_revenue'],0,',','.') . '</td></tr>';
                $supplierTotal += $row['total_revenue']; $grandTotal += $row['total_revenue'];
                if ($i === array_key_last($data)) {
                    $html .= '<tr class="total-row"><td colspan="7" class="text-right">Subtotal ' . htmlspecialchars($currentSupplier) . ':</td><td class="text-right">Rp ' . number_format($supplierTotal,0,',','.') . '</td></tr>';
                }
            }
            $html .= '<tr class="grand-total"><td colspan="7" class="text-right">GRAND TOTAL:</td><td class="text-right">Rp ' . number_format($grandTotal,0,',','.') . '</td></tr>';
        } else {
            $data = $tm->getSalesByDate($startDate, $endDate);
            $html .= '<div class="header"><h1>LAPORAN PENJUALAN</h1>
                <p>Periode: ' . date('d/m/Y', strtotime($startDate)) . ' s/d ' . date('d/m/Y', strtotime($endDate)) . '</p></div>';
            $html .= '<table><thead><tr><th>No</th><th>Invoice</th><th>Tanggal</th><th>Kasir</th><th>Customer</th><th>Subtotal</th><th>Diskon</th><th>Total</th></tr></thead><tbody>';
            $no = 1; $grandTotal = 0;
            foreach ($data as $t) {
                $html .= '<tr><td class="text-center">' . $no++ . '</td><td>' . htmlspecialchars($t['invoice_number']) . '</td><td>' . date('d/m/Y H:i', strtotime($t['transaction_date'])) . '</td><td>' . htmlspecialchars($t['cashier_name']) . '</td><td>' . htmlspecialchars($t['customer_name'] ?? 'Umum') . '</td><td class="text-right">Rp ' . number_format($t['subtotal'],0,',','.') . '</td><td class="text-right">Rp ' . number_format($t['discount'],0,',','.') . '</td><td class="text-right">Rp ' . number_format($t['total'],0,',','.') . '</td></tr>';
                $grandTotal += $t['total'];
            }
            $html .= '<tr class="grand-total"><td colspan="7" class="text-right">TOTAL:</td><td class="text-right">Rp ' . number_format($grandTotal,0,',','.') . '</td></tr>';
        }
        $html .= '</tbody></table></body></html>';
        return $html;
    }

    public function stock()
    {
        checkAccess('reports');
        $products = $this->loadModel('Product')->getAllWithRelations();
        view('v_reports_stock', ['products' => $products]);
    }

    public function top_products()
    {
        checkAccess('reports');
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate   = $_GET['end_date']   ?? date('Y-m-d');
        $pm = $this->loadModel('Product');
        $tm = $this->loadModel('Transaction');
        $topProducts = $pm->getTopProducts($startDate, $endDate);
        $totalTransactions = count($tm->getSalesByDate($startDate, $endDate));
        $grandRevenue = array_sum(array_column($topProducts, 'total_revenue'));
        view('v_top_products', [
            'topProducts'       => $topProducts,
            'startDate'         => $startDate,
            'endDate'           => $endDate,
            'totalTransactions' => $totalTransactions,
            'grandRevenue'      => $grandRevenue,
        ]);
    }

    public function profit()
    {
        checkAccess('reports');
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate   = $_GET['end_date']   ?? date('Y-m-d');
        $tm      = $this->loadModel('Transaction');
        $summary = $tm->getProfitSummary($startDate, $endDate);
        $daily   = $tm->getProfitByDate($startDate, $endDate);
        $byProd  = $tm->getProfitByProduct($startDate, $endDate);
        view('v_reports_profit', [
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'summary'   => $summary,
            'daily'     => $daily,
            'byProduct' => $byProd,
        ]);
    }

    /* ─────────────────────────────────────────────
       ANALYTICS DASHBOARD (fitur baru)
    ───────────────────────────────────────────── */
    public function analytics()
    {
        checkAccess('reports');
        $period = $_GET['period'] ?? '30';
        $startDate = date('Y-m-d', strtotime("-{$period} days"));
        $endDate   = date('Y-m-d');

        $tm = $this->loadModel('Transaction');
        $pm = $this->loadModel('Product');

        // Data untuk charts
        $dailySales    = $tm->getDailySales($startDate, $endDate);
        $topProducts   = $pm->getTopProducts($startDate, $endDate, 10);
        $byCategory    = $tm->getSalesByCategory($startDate, $endDate);
        $byPayment     = $tm->getSalesByPaymentMethod($startDate, $endDate);
        $hourlyPattern = $tm->getHourlyPattern($startDate, $endDate);
        $summary       = $tm->getProfitSummary($startDate, $endDate);

        view('v_analytics', [
            'period'        => $period,
            'startDate'     => $startDate,
            'endDate'       => $endDate,
            'dailySales'    => $dailySales,
            'topProducts'   => $topProducts,
            'byCategory'    => $byCategory,
            'byPayment'     => $byPayment,
            'hourlyPattern' => $hourlyPattern,
            'summary'       => $summary,
        ]);
    }
}