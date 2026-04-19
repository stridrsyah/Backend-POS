<?php
require_once 'core/Controller.php';

class CategoriesController extends Controller
{
    public function index()
    {
        checkAccess('categories');
        view('v_kategori', [
            'categories' => $this->loadModel('Category')->getWithDetails(),
            'suppliers'  => $this->loadModel('Supplier')->all(),
        ]);
    }

    public function store()
    {
        checkRole(['admin', 'manager']);
        $this->validateCsrf();

        $supplierId = !empty($_POST['supplier_id']) ? intval($_POST['supplier_id']) : null;
        if (!$supplierId) {
            flashMessage('error', 'Supplier wajib dipilih');
            redirect('categories');
            return;
        }

        $this->loadModel('Category')->create([
            'name'        => sanitizeInput($_POST['name']),
            'description' => sanitizeInput($_POST['description'] ?? ''),
            'supplier_id' => $supplierId,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        logActivity('create_category', 'categories', 'Tambah kategori: ' . sanitizeInput($_POST['name']));
        flashMessage('success', 'Kategori berhasil ditambahkan');
        redirect('categories');
    }

    public function update($id)
    {
        checkRole(['admin', 'manager']);
        $this->validateCsrf();

        $supplierId = !empty($_POST['supplier_id']) ? intval($_POST['supplier_id']) : null;
        if (!$supplierId) {
            flashMessage('error', 'Supplier wajib dipilih');
            redirect('categories');
            return;
        }

        $this->loadModel('Category')->update($id, [
            'name'        => sanitizeInput($_POST['name']),
            'description' => sanitizeInput($_POST['description'] ?? ''),
            'supplier_id' => $supplierId,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        logActivity('update_category', 'categories', 'Edit kategori ID: ' . $id);
        flashMessage('success', 'Kategori berhasil diupdate');
        redirect('categories');
    }

    public function delete($id)
    {
        checkRole(['admin', 'manager']);
        $category = $this->loadModel('Category')->find($id);
        if (!$category) {
            flashMessage('error', 'Kategori tidak ditemukan');
            redirect('categories');
            return;
        }
        $this->loadModel('Category')->forceDelete($id);
        logActivity('delete_category', 'categories', 'Hapus kategori ID: ' . $id . ' (' . ($category['name'] ?? '') . ')');
        flashMessage('success', 'Kategori berhasil dihapus');
        redirect('categories');
    }
}