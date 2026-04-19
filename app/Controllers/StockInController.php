<?php
require_once 'core/Controller.php';

class StockInController extends Controller
{
    public function index()
    {
        checkAccess('stockin');
        $sim    = $this->loadModel('StockIn');
        $pm     = $this->loadModel('Product');
        $sm     = $this->loadModel('Supplier');

        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate   = $_GET['end_date']   ?? date('Y-m-d');

        view('v_stockin', [
            'stockIns'   => $sim->getByDateRange($startDate, $endDate),
            'products'   => $pm->getActiveProducts(),
            'suppliers'  => $sm->all(),
            'startDate'  => $startDate,
            'endDate'    => $endDate,
            'totalCost'  => $sim->getTotalCostByDate($startDate, $endDate),
        ]);
    }

    public function store()
    {
        checkRole(['admin', 'manager']);
        $this->validateCsrf();

        $productId  = intval($_POST['product_id']);
        $supplierId = intval($_POST['supplier_id']) ?: null;
        $qty        = intval($_POST['quantity']);
        $unitCost   = floatval($_POST['unit_cost']);
        $notes      = sanitizeInput($_POST['notes'] ?? '');

        if ($qty <= 0) {
            flashMessage('error', 'Jumlah harus lebih dari 0');
            redirect('stockin');
        }

        // Simpan record stok masuk
        $this->loadModel('StockIn')->create([
            'product_id'  => $productId,
            'supplier_id' => $supplierId,
            'quantity'    => $qty,
            'unit_cost'   => $unitCost,
            'total_cost'  => $qty * $unitCost,
            'notes'       => $notes,
            'created_by'  => $_SESSION['user_id'],
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        // Update stok produk
        $this->loadModel('Product')->updateStock($productId, $qty);

        logActivity('stock_in', 'stockin', "Stok masuk: produk ID {$productId}, qty {$qty}");
        flashMessage('success', "Stok berhasil ditambahkan (+{$qty})");
        redirect('stockin');
    }
}
