<?php
require_once 'core/Controller.php';

class DashboardController extends Controller
{
    public function index()
    {
        checkAccess('dashboard');

        $tm = $this->loadModel('Transaction');
        $pm = $this->loadModel('Product');

        // Get total customers - METODE AMAN
        $totalCustomers = 0;
        try {
            // Coba load Customer model
            $cm = $this->loadModel('Customer');
            $totalCustomers = $cm->count();
        } catch (Exception $e) {
            // Jika gagal, set default 0 (tidak error)
            $totalCustomers = 0;
        }

        // Get recent transactions dengan relasi lengkap
        $recentTransactions = $tm->getAllWithRelations();
        // Batasi 10 transaksi terbaru
        if (!empty($recentTransactions)) {
            $recentTransactions = array_slice($recentTransactions, 0, 10);
        } else {
            $recentTransactions = []; // array kosong jika tidak ada data
        }

        view('v_dashboard', [
            'todayRevenue'        => $tm->getTodayRevenue(),
            'todayTransactions'   => count($tm->getTodayTransactions()),
            'monthlyRevenue'      => $tm->getMonthlyRevenue(),
            'lowStockProducts'    => $pm->getLowStock(),
            'totalProducts'       => $pm->count(),
            'totalCustomers'      => $totalCustomers,
            'recentTransactions'  => $recentTransactions
        ]);
    }
}
