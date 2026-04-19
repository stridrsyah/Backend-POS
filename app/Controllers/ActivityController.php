<?php
require_once 'core/Controller.php';
class ActivityController extends Controller {
    public function index() {
        checkAccess('activity');
        $startDate = $_GET['start_date'] ?? date('Y-m-d');
        $endDate   = $_GET['end_date']   ?? date('Y-m-d');
        $module    = $_GET['module']     ?? '';
        $logModel  = $this->loadModel('ActivityLog');
        view('v_activity_log', [
            'logs'      => $logModel->getByDateRange($startDate, $endDate, $module ?: null),
            'summary'   => $logModel->getSummary($startDate, $endDate),
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'module'    => $module
        ]);
    }
}
