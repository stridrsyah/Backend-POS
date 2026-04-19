<?php
require_once 'core/Controller.php';

class ShiftController extends Controller
{
    public function index()
    {
        checkAccess('shift');
        $tm = $this->loadModel('Transaction');

        // Ambil data transaksi hari ini untuk kasir yang sedang login
        $userId    = $_SESSION['user_id'];
        $today     = date('Y-m-d');
        $role      = $_SESSION['user_role'];

        // Admin/manager bisa lihat semua kasir, kasir hanya miliknya
        if (in_array($role, ['admin', 'manager'])) {
            $sql = "SELECT t.*, u.name as cashier_name
                    FROM transactions t
                    LEFT JOIN users u ON t.user_id = u.id
                    WHERE DATE(t.transaction_date) = ?
                    ORDER BY t.transaction_date DESC";
            $transactions = $this->loadModel('Transaction')->query($sql, [$today]);
        } else {
            $sql = "SELECT t.*, u.name as cashier_name
                    FROM transactions t
                    LEFT JOIN users u ON t.user_id = u.id
                    WHERE DATE(t.transaction_date) = ? AND t.user_id = ?
                    ORDER BY t.transaction_date DESC";
            $transactions = $this->loadModel('Transaction')->query($sql, [$today, $userId]);
        }

        // Ringkasan
        $totalRevenue  = array_sum(array_column($transactions, 'total'));
        $totalDiscount = array_sum(array_column($transactions, 'discount'));
        $totalTrx      = count($transactions);

        // Per kasir (untuk admin/manager)
        $perCashier = [];
        foreach ($transactions as $t) {
            $cn = $t['cashier_name'];
            if (!isset($perCashier[$cn])) {
                $perCashier[$cn] = ['name' => $cn, 'count' => 0, 'total' => 0, 'discount' => 0];
            }
            $perCashier[$cn]['count']++;
            $perCashier[$cn]['total']    += $t['total'];
            $perCashier[$cn]['discount'] += $t['discount'];
        }

        view('v_shift', [
            'transactions'  => $transactions,
            'totalRevenue'  => $totalRevenue,
            'totalDiscount' => $totalDiscount,
            'totalTrx'      => $totalTrx,
            'perCashier'    => array_values($perCashier),
            'today'         => $today,
        ]);
    }
}
