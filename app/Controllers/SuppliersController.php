<?php
require_once 'core/Controller.php';
class SuppliersController extends Controller {
    public function index()   { checkAccess('suppliers'); view('v_supplier', ['suppliers' => $this->loadModel('Supplier')->getWithProductCount()]); }
    public function create()  { checkAccess('suppliers'); redirect('suppliers'); }
    public function store()   {
        checkRole(['admin','manager']); $this->validateCsrf();
        $this->loadModel('Supplier')->create(['name'=>sanitizeInput($_POST['name']),'email'=>sanitizeInput($_POST['email']??''),'phone'=>sanitizeInput($_POST['phone']??''),'address'=>sanitizeInput($_POST['address']??''),'company'=>sanitizeInput($_POST['company']??''),'description'=>sanitizeInput($_POST['description']??''),'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        logActivity('create_supplier','suppliers','Tambah supplier: '.sanitizeInput($_POST['name']));
        flashMessage('success','Supplier berhasil ditambahkan'); redirect('suppliers');
    }
    public function edit($id) { checkAccess('suppliers'); redirect('suppliers'); }
    public function update($id) {
        checkRole(['admin','manager']); $this->validateCsrf();
        $this->loadModel('Supplier')->update($id,['name'=>sanitizeInput($_POST['name']),'email'=>sanitizeInput($_POST['email']??''),'phone'=>sanitizeInput($_POST['phone']??''),'address'=>sanitizeInput($_POST['address']??''),'company'=>sanitizeInput($_POST['company']??''),'description'=>sanitizeInput($_POST['description']??''),'updated_at'=>date('Y-m-d H:i:s')]);
        logActivity('update_supplier','suppliers','Edit supplier ID: '.$id);
        flashMessage('success','Supplier berhasil diupdate'); redirect('suppliers');
    }
    public function delete($id) {
        checkRole(['admin','manager']);
        $this->loadModel('Supplier')->delete($id);
        logActivity('delete_supplier','suppliers','Hapus supplier ID: '.$id);
        flashMessage('success','Supplier berhasil dihapus'); redirect('suppliers');
    }
}
