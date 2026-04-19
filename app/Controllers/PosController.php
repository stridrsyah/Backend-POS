<?php
class PosController extends Controller
{

    public function index()
    {
        checkAccess('pos');

        $productModel = $this->loadModel('Product');
        $customerModel = $this->loadModel('Customer');
        $transactionModel = $this->loadModel('Transaction');
        $receiptSettingModel = $this->loadModel('ReceiptSetting');
        $ownerId = $_SESSION['owner_id'] ?? $_SESSION['user_id'];
        $products = $productModel->getAllByOwner($ownerId);
        $receiptSettings = $receiptSettingModel->getSettings();

        $data = [
            'customers' => $customerModel->all(),
            'invoiceNumber' => $transactionModel->generateInvoiceNumber(),
            'showCustomer' => (int)($receiptSettings['show_customer'] ?? 1),
        ];

        view('v_pos', $data);
    }

    public function searchProduct()
    {
        checkAccess('pos');

        $barcode = $_GET['barcode'] ?? '';

        $productModel = $this->loadModel('Product');
        $product = $productModel->getByBarcode($barcode);

        if ($product) {
            $this->json([
                'success' => true,
                'product' => $product
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
    }

    public function searchByName()
    {
        checkAccess('pos');

        $keyword = trim($_GET['keyword'] ?? '');

        $productModel = $this->loadModel('Product');

        // Cari by nama DAN barcode sekaligus
        $products = $productModel->searchProducts($keyword);

        $this->json([
            'success' => true,
            'products' => $products
        ]);
    }


    public function cart()
    {
        checkAccess('pos');
        $customerModel = $this->loadModel('Customer');
        $transactionModel = $this->loadModel('Transaction');
        $receiptSettingModel = $this->loadModel('ReceiptSetting');
        $receiptSettings = $receiptSettingModel->getSettings();
        $data = [
            'customers'     => $customerModel->all(),
            'invoiceNumber' => $transactionModel->generateInvoiceNumber(),
            'showCustomer'  => (int)($receiptSettings['show_customer'] ?? 1),
        ];
        view('v_pos_cart', $data);
    }
    public function checkout()
    {
        checkAccess('pos');

        // Log semua POST data untuk debug
        error_log("POST Data: " . print_r($_POST, true));

        // CSRF validation - tambah try catch
        try {
            $this->validateCsrf();
        } catch (Exception $e) {
            error_log("CSRF Error: " . $e->getMessage());
            $this->json([
                'success' => false,
                'message' => 'CSRF validation failed: ' . $e->getMessage()
            ], 400);
            return;
        }

        if (file_exists(__DIR__ . '/../Helpers/PrinterHelper.php'))
            require_once __DIR__ . '/../Helpers/PrinterHelper.php';

        try {
            $cartItems = json_decode($_POST['cart_items'], true);

            if (empty($cartItems)) {
                throw new Exception('Keranjang kosong');
            }

            $subtotal = floatval($_POST['subtotal']);
            $discount = floatval($_POST['discount'] ?? 0);
            $tax = floatval($_POST['tax'] ?? 0);
            $total = floatval($_POST['total']);
            $paymentAmount = floatval($_POST['payment_amount']);
            $changeAmount = floatval($_POST['change_amount']);

            // Prepare transaction data
            $transactionData = [
                'invoice_number' => sanitizeInput($_POST['invoice_number']),
                'user_id' => $_SESSION['user_id'],
                'customer_id' => !empty($_POST['customer_id']) ? intval($_POST['customer_id']) : null,
                'transaction_date' => date('Y-m-d H:i:s'),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => sanitizeInput($_POST['payment_method']),
                'payment_amount' => $paymentAmount,
                'change_amount' => $changeAmount,
                'notes' => sanitizeInput($_POST['notes'] ?? ''),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Prepare transaction details
            $details = [];
            foreach ($cartItems as $item) {
                $details[] = [
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal']
                ];
            }

            $transactionModel = $this->loadModel('Transaction');
            $transactionId = $transactionModel->createWithDetails($transactionData, $details);

            // Get customer name
            $customerName = 'Pelanggan Umum';
            if ($transactionData['customer_id']) {
                $customerModel = $this->loadModel('Customer');
                $customer = $customerModel->find($transactionData['customer_id']);
                if ($customer) {
                    $customerName = $customer['name'];
                }
            }

            // AUTO PRINT ke Thermal Printer (dengan error handling)
            // AUTO PRINT ke Thermal Printer
            $printSuccess = false;
            try {
                // Ganti "POS-58" dengan nama printer Anda yang sebenarnya!
                $printer = new PrinterHelper("POS-58");
                $printSuccess = $printer->printReceipt($transactionData, $details, $customerName);
            } catch (Exception $e) {
                error_log("Print Error: " . $e->getMessage());
                error_log("Print Stack: " . $e->getTraceAsString());
            }

            $this->json([
                'success' => true,
                'message' => 'Transaksi berhasil' . ($printSuccess ? ' dan struk tercetak!' : ''),
                'transaction_id' => $transactionId,
                'invoice_number' => $transactionData['invoice_number'],
                'print_status' => $printSuccess
            ]);
        } catch (Exception $e) {
            error_log("Checkout Error: " . $e->getMessage());
            $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function receipt($id)
    {
        checkAccess('pos');

        $transactionModel = $this->loadModel('Transaction');
        $transaction = $transactionModel->find($id);

        if (!$transaction) {
            flashMessage('error', 'Transaksi tidak ditemukan');
            redirect('pos');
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

        $data = [
            'transaction' => $transaction,
            'details' => $details,
            'customerName' => $customerName
        ];

        view('v_receipt', $data);
    }
}