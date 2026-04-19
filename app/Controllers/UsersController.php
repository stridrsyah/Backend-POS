<?php
require_once 'core/Controller.php';
class UsersController extends Controller {
    public function index()  { checkAccess('users'); view('v_users', ['users' => $this->loadModel('User')->all()]); }
    public function create() { checkAccess('users'); redirect('users'); }
    public function store()  {
        checkRole(['admin', 'manager']); $this->validateCsrf();
        $this->loadModel('User')->create(['name'=>sanitizeInput($_POST['name']),'email'=>sanitizeInput($_POST['email']),'password'=>password_hash($_POST['password'],PASSWORD_DEFAULT),'role'=>sanitizeInput($_POST['role']),'phone'=>sanitizeInput($_POST['phone']??''),'address'=>sanitizeInput($_POST['address']??''),'is_active'=>1,'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        logActivity('create_user','users','Tambah user: '.sanitizeInput($_POST['name']).' role: '.sanitizeInput($_POST['role']));
        flashMessage('success','User berhasil ditambahkan'); redirect('users');
    }
    public function edit($id)  { checkAccess('users'); redirect('users'); }
    public function update($id) {
        checkRole(['admin', 'manager']); $this->validateCsrf();
        // Admin tidak boleh edit akun Manager
        $target = $this->loadModel('User')->find($id);
        if ($_SESSION['user_role'] === 'admin' && $target && $target['role'] === 'manager') {
            flashMessage('error', 'Admin tidak diizinkan mengubah akun Manager.');
            redirect('users');
            return;
        }
        $data = ['name'=>sanitizeInput($_POST['name']),'email'=>sanitizeInput($_POST['email']),'role'=>sanitizeInput($_POST['role']),'phone'=>sanitizeInput($_POST['phone']??''),'address'=>sanitizeInput($_POST['address']??''),'is_active'=>isset($_POST['is_active'])?1:0,'updated_at'=>date('Y-m-d H:i:s')];
        if (!empty($_POST['password'])) $data['password'] = password_hash($_POST['password'],PASSWORD_DEFAULT);
        $this->loadModel('User')->update($id,$data);
        logActivity('update_user','users','Edit user ID: '.$id.' - '.$data['name']);
        flashMessage('success','User berhasil diupdate'); redirect('users');
    }
    public function delete($id) {
        checkRole(['admin', 'manager']);
        if ($id == $_SESSION['user_id']) { flashMessage('error','Tidak dapat menghapus user yang sedang login'); redirect('users'); }
        // Admin tidak boleh hapus Manager
        $target = $this->loadModel('User')->find($id);
        if ($_SESSION['user_role'] === 'admin' && $target && $target['role'] === 'manager') {
            flashMessage('error', 'Admin tidak diizinkan menghapus akun Manager.');
            redirect('users');
            return;
        }
        $u = $this->loadModel('User')->find($id);
        $this->loadModel('User')->delete($id);
        logActivity('delete_user','users','Hapus user: '.($u['name']??$id));
        flashMessage('success','User berhasil dihapus'); redirect('users');
    }
}
