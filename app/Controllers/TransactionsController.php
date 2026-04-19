<?php
require_once 'core/Controller.php';
require_once __DIR__ . '/../Helpers/PrinterHelper.php';

class TransactionsController extends Controller {
    public function index() {
        checkAccess('transactions');
        view('v_transaksi', ['transactions' => $this->loadModel('Transaction')->getAllWithRelations()]);
    }
    
    public function detail($id) {
        checkAccess('transactions');
        $tm = $this->loadModel('Transaction');
        $transaction = $tm->find($id);
        if (!$transaction) { flashMessage('error','Transaksi tidak ditemukan'); redirect('transactions'); }
        $details     = $tm->getDetails($id);
        $customerName = 'Pelanggan Umum';
        if (!empty($transaction['customer_id'])) {
            $cm = $this->loadModel('Customer');
            $customer = $cm->find($transaction['customer_id']);
            if ($customer) $customerName = $customer['name'];
        }
        view('v_transaksi_detail', compact('transaction','details','customerName'));
    }
    
    public function reprint($id) {
        checkAccess('transactions');
        
        try {
            $transactionModel = $this->loadModel('Transaction');
            $transaction = $transactionModel->find($id);
            
            if (!$transaction) {
                $this->json(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
                return;
            }
            
            $details = $transactionModel->getDetails($id);
            
            // Get customer name
            $customerName = 'Pelanggan Umum';
            if ($transaction['customer_id']) {
                $customerModel = $this->loadModel('Customer');
                $customer = $customerModel->find($transaction['customer_id']);
                if ($customer) {
                    $customerName = $customer['name'];
                }
            }
            
            // Auto print ke thermal printer
            $printSuccess = false;
            try {
                $printer = new PrinterHelper("POS-58");
                $printSuccess = $printer->printReceipt($transaction, $details, $customerName);
            } catch (Exception $e) {
                error_log("Reprint Error: " . $e->getMessage());
            }
            
            if ($printSuccess) {
                $this->json(['success' => true, 'message' => 'Struk berhasil dicetak ulang']);
            } else {
                $this->json(['success' => false, 'message' => 'Gagal mencetak struk. Periksa koneksi printer.']);
            }
            
        } catch (Exception $e) {
            error_log("Reprint Error: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}