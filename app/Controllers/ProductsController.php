<?php
require_once 'core/Controller.php';

class ProductsController extends Controller
{
    public function index()
    {
        checkAccess('products');
        $pm = $this->loadModel('Product');
        view('v_dataproduk', [
            'products'   => $pm->getAllWithRelations(),
            'categories' => $this->loadModel('Category')->all(),
            'suppliers'  => $this->loadModel('Supplier')->all(),
        ]);
    }


    public function checkBarcode()
    {
        $barcode = trim($_GET['barcode'] ?? '');
        if (empty($barcode)) {
            $this->json(['available' => false, 'message' => 'Barcode kosong']);
            return;
        }
        $pm      = $this->loadModel('Product');
        $existing = $pm->getByBarcode($barcode);
        $sql    = "SELECT id FROM products WHERE barcode = ? LIMIT 1";
        $result = $pm->query($sql, [$barcode]);
        $this->json([
            'available' => empty($result),
            'barcode'   => $barcode,
        ]);
    }

    public function create() { checkAccess('products'); redirect('products'); }

    public function store()
    {
        checkRole(['admin', 'manager']);
        $this->validateCsrf();
        $photo = null;
        if (!empty($_FILES['photo']['name'])) $photo = $this->uploadPhoto($_FILES['photo']);
        $data = [
            'category_id'    => $_POST['category_id'] ?: null,
            'supplier_id'    => $_POST['supplier_id'] ?: null,
            'barcode'        => sanitizeInput($_POST['barcode']),
            'name'           => sanitizeInput($_POST['name']),
            'description'    => sanitizeInput($_POST['description'] ?? ''),
            'purchase_price' => floatval($_POST['purchase_price']),
            'selling_price'  => floatval($_POST['selling_price']),
            'stock'          => intval($_POST['stock']),
            'min_stock'      => intval($_POST['min_stock']),
            'unit'           => sanitizeInput($_POST['unit']),
            'photo'          => $photo,
            'is_active'      => 1,
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s')
        ];
        $this->loadModel('Product')->create($data);
        logActivity('create_product', 'products', 'Tambah produk: ' . $data['name']);
        flashMessage('success', 'Produk berhasil ditambahkan');
        redirect('products');
    }

    public function edit($id) { checkAccess('products'); redirect('products'); }

    public function update($id)
    {
        checkRole(['admin', 'manager']);
        $this->validateCsrf();
        $pm      = $this->loadModel('Product');
        $product = $pm->find($id);
        $photo   = $product['photo'];
        if (!empty($_FILES['photo']['name'])) $photo = $this->uploadPhoto($_FILES['photo']);
        $data = [
            'category_id'    => $_POST['category_id'] ?: null,
            'supplier_id'    => $_POST['supplier_id'] ?: null,
            'barcode'        => sanitizeInput($_POST['barcode']),
            'name'           => sanitizeInput($_POST['name']),
            'description'    => sanitizeInput($_POST['description'] ?? ''),
            'purchase_price' => floatval($_POST['purchase_price']),
            'selling_price'  => floatval($_POST['selling_price']),
            'stock'          => intval($_POST['stock']),
            'min_stock'      => intval($_POST['min_stock']),
            'unit'           => sanitizeInput($_POST['unit']),
            'photo'          => $photo,
            'updated_at'     => date('Y-m-d H:i:s')
        ];
        $pm->update($id, $data);
        logActivity('update_product', 'products', 'Edit produk ID: ' . $id . ' - ' . $data['name']);
        flashMessage('success', 'Produk berhasil diupdate');
        redirect('products');
    }

    public function delete($id)
    {
        checkRole(['admin', 'manager']);
        $p = $this->loadModel('Product')->find($id);
        $this->loadModel('Product')->delete($id);
        logActivity('delete_product', 'products', 'Hapus produk: ' . ($p['name'] ?? $id));
        flashMessage('success', 'Produk berhasil dihapus');
        redirect('products');
    }


    /**
     * Preview PDF di browser (via print dialog) — tetap tersedia
     */
    public function exportPdf()
    {
        checkAccess('products');
        $pm = $this->loadModel('Product');
        view('v_produk_pdf', [
            'products'   => $pm->getAllWithRelations(),
            'categories' => $this->loadModel('Category')->all(),
            'suppliers'  => $this->loadModel('Supplier')->all(),
            'generated'  => date('d/m/Y H:i'),
            'user'       => $_SESSION['user_name'] ?? 'Admin',
        ]);
    }

    /**
     * Download PDF langsung — generate server-side via mPDF
     * URL: index.php?url=products/downloadPdf
     *
     * SETUP (satu kali):
     *   composer require mpdf/mpdf
     */
    public function downloadPdf()
    {
        checkAccess('products');
        $pm = $this->loadModel('Product');

        // Siapkan variabel yang dibutuhkan template
        $products   = $pm->getAllWithRelations();
        $categories = $this->loadModel('Category')->all();
        $suppliers  = $this->loadModel('Supplier')->all();
        $generated  = date('d/m/Y H:i');
        $user       = $_SESSION['user_name'] ?? 'Admin';

        // Load template generator PDF
        // Template ini akan langsung output PDF dan exit
        require_once __DIR__ . '/../Views/v_produk_pdf_download.php';
    }

    public function printBarcode($id)
    {
        checkAccess('products');
        view('v_barcode', ['product' => $this->loadModel('Product')->find($id)]);
    }

    public function barcodeAll()
    {
        checkAccess('products');
        view('v_barcode_all', [
            'products'   => $this->loadModel('Product')->getAllWithRelations(),
            'categories' => $this->loadModel('Category')->all(),
        ]);
    }

    private function uploadPhoto($file)
    {
        $dir = PUBLIC_PATH . 'uploads/products/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $fileName = time() . '_' . basename($file['name']);
        if (move_uploaded_file($file['tmp_name'], $dir . $fileName)) return $fileName;
        return null;
    }
}