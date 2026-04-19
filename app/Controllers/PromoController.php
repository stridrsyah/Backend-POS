<?php
require_once 'core/Controller.php';

class PromoController extends Controller
{
    public function index()
    {
        checkAccess('promo');
        view('v_promo', [
            'promos' => $this->loadModel('Promo')->getAll(),
        ]);
    }

    public function store()
    {
        checkRole(['admin', 'manager']);
        $this->validateCsrf();

        $type      = $_POST['type'] ?? 'percent';
        $value     = floatval($_POST['value'] ?? 0);
        $minOrder  = floatval($_POST['min_order'] ?? 0);
        $maxDisc   = floatval($_POST['max_discount'] ?? 0);
        $startDate = $_POST['start_date'] ?: null;
        $endDate   = $_POST['end_date']   ?: null;
        $code      = strtoupper(trim($_POST['code'] ?? ''));

        if ($value <= 0) {
            flashMessage('error', 'Nilai diskon harus lebih dari 0');
            redirect('promo');
        }

        $this->loadModel('Promo')->create([
            'name'         => sanitizeInput($_POST['name']),
            'code'         => $code ?: null,
            'type'         => $type,
            'value'        => $value,
            'min_order'    => $minOrder,
            'max_discount' => $maxDisc ?: null,
            'start_date'   => $startDate,
            'end_date'     => $endDate,
            'is_active'    => isset($_POST['is_active']) ? 1 : 0,
            'description'  => sanitizeInput($_POST['description'] ?? ''),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        logActivity('create_promo', 'promo', 'Tambah promo: ' . sanitizeInput($_POST['name']));
        flashMessage('success', 'Promo berhasil ditambahkan');
        redirect('promo');
    }

    public function update($id)
    {
        checkRole(['admin', 'manager']);
        $this->validateCsrf();

        $this->loadModel('Promo')->update($id, [
            'name'         => sanitizeInput($_POST['name']),
            'code'         => strtoupper(trim($_POST['code'] ?? '')) ?: null,
            'type'         => $_POST['type'] ?? 'percent',
            'value'        => floatval($_POST['value'] ?? 0),
            'min_order'    => floatval($_POST['min_order'] ?? 0),
            'max_discount' => floatval($_POST['max_discount'] ?? 0) ?: null,
            'start_date'   => $_POST['start_date'] ?: null,
            'end_date'     => $_POST['end_date']   ?: null,
            'is_active'    => isset($_POST['is_active']) ? 1 : 0,
            'description'  => sanitizeInput($_POST['description'] ?? ''),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        logActivity('update_promo', 'promo', 'Edit promo ID: ' . $id);
        flashMessage('success', 'Promo berhasil diupdate');
        redirect('promo');
    }

    public function delete($id)
    {
        checkRole(['admin', 'manager']);
        $this->loadModel('Promo')->delete($id);
        logActivity('delete_promo', 'promo', 'Hapus promo ID: ' . $id);
        flashMessage('success', 'Promo berhasil dihapus');
        redirect('promo');
    }

    public function toggleActive($id)
    {
        checkRole(['admin', 'manager']);
        $promo = $this->loadModel('Promo')->find($id);
        if ($promo) {
            $this->loadModel('Promo')->update($id, [
                'is_active'  => $promo['is_active'] ? 0 : 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
        redirect('promo');
    }

    /** API: cek kode promo dari POS (JSON) */
    public function check()
    {
        $code  = $_GET['code'] ?? '';
        $total = floatval($_GET['total'] ?? 0);
        $promo = $this->loadModel('Promo')->findByCode($code);

        if (!$promo) {
            $this->json(['success' => false, 'message' => 'Kode promo tidak ditemukan atau tidak aktif']);
            return;
        }

        if ($total < $promo['min_order']) {
            $this->json(['success' => false, 'message' => 'Minimal order ' . number_format($promo['min_order'], 0, ',', '.')]);
            return;
        }

        // Hitung nilai diskon
        if ($promo['type'] === 'percent') {
            $disc = $total * ($promo['value'] / 100);
            if ($promo['max_discount'] && $disc > $promo['max_discount']) {
                $disc = $promo['max_discount'];
            }
        } else {
            $disc = $promo['value'];
        }

        $disc = min($disc, $total); // tidak boleh melebihi total

        $this->json([
            'success'       => true,
            'promo'         => $promo,
            'discount_amount' => $disc,
            'message'       => 'Promo berhasil diterapkan!'
        ]);
    }
}
