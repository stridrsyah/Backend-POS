<?php
require_once 'core/Controller.php';

class AnalyticsController extends Controller
{
    public function index()
    {
        checkAccess('reports');
        $period    = intval($_GET['period'] ?? 30);
        $endDate   = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime("-{$period} days"));

        $tm = $this->loadModel('Transaction');
        $pm = $this->loadModel('Product');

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
