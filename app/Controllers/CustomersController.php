<?php
require_once 'core/Controller.php';

class CustomersController extends Controller
{
    public function index()
    {
        checkAccess('customers');

        $customerModel = $this->loadModel('Customer');
        $customers = $customerModel->getWithTransactionCount();

        // Debug: Log jika data kosong
        if (empty($customers)) {
            error_log("WARNING: No customers found in database");
        }

        view('v_customer', [
            'customers' => $customers
        ]);
    }

    public function create()
    {
        checkAccess('customers');
        redirect('customers');
    }

    public function store()
    {
        checkAuth();
        $this->validateCsrf();

        $customerModel = $this->loadModel('Customer');

        $data = [
            'name'       => sanitizeInput($_POST['name']),
            'email'      => sanitizeInput($_POST['email'] ?? ''),
            'phone'      => sanitizeInput($_POST['phone'] ?? ''),
            'address'    => sanitizeInput($_POST['address'] ?? ''),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $customerId = $customerModel->create($data);

        logActivity('create_customer', 'customers', 'Tambah customer: ' . $data['name']);
        flashMessage('success', 'Customer berhasil ditambahkan');

        redirect('customers');
    }

    public function edit($id)
    {
        checkAccess('customers');
        redirect('customers');
    }

    public function update($id)
    {
        checkAuth();
        $this->validateCsrf();

        $customerModel = $this->loadModel('Customer');

        $data = [
            'name'       => sanitizeInput($_POST['name']),
            'email'      => sanitizeInput($_POST['email'] ?? ''),
            'phone'      => sanitizeInput($_POST['phone'] ?? ''),
            'address'    => sanitizeInput($_POST['address'] ?? ''),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $customerModel->update($id, $data);

        logActivity('update_customer', 'customers', 'Edit customer ID: ' . $id);
        flashMessage('success', 'Customer berhasil diupdate');

        redirect('customers');
    }

    public function delete($id)
    {
        checkRole(['admin', 'manager']);

        $customerModel = $this->loadModel('Customer');

        // Cek apakah customer memiliki transaksi
        $customer = $customerModel->getWithStats($id);

        if ($customer && $customer['transaction_count'] > 0) {
            flashMessage('error', 'Customer tidak dapat dihapus karena memiliki riwayat transaksi');
            redirect('customers');
        }

        $customerModel->delete($id);

        logActivity('delete_customer', 'customers', 'Hapus customer ID: ' . $id);
        flashMessage('success', 'Customer berhasil dihapus');

        redirect('customers');
    }

    /**
     * Debug endpoint - hapus setelah testing
     */
    public function debug()
    {
        checkRole(['admin', 'manager']);

        $customerModel = $this->loadModel('Customer');
        $debugInfo = $customerModel->debugTransactionLinks();

        echo "<h2>Debug Customer Transactions</h2>";
        echo "<pre>";
        print_r($debugInfo);
        echo "</pre>";

        echo "<h3>Sample Customers:</h3>";
        echo "<pre>";
        $customers = $customerModel->getWithTransactionCount();
        print_r(array_slice($customers, 0, 5));
        echo "</pre>";

        exit;
    }
}
