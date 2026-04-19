<?php


class Category extends Model
{
    protected string $table = 'categories';

    public function getWithProductCount()
    {
        $sql = "SELECT c.*, COUNT(p.id) as product_count
                FROM categories c
                LEFT JOIN products p ON c.id = p.category_id
                GROUP BY c.id
                ORDER BY c.name ASC";
        return $this->query($sql);
    }

    public function getWithDetails()
    {
        // Pastikan kolom supplier_id sudah ada
        $this->ensureSupplierColumn();

        $sql = "SELECT c.*,
                    COUNT(DISTINCT p.id) as product_count,
                    s.name as supplier_name,
                    s.id as supplier_id
                FROM categories c
                LEFT JOIN suppliers s ON c.supplier_id = s.id
                LEFT JOIN products p ON c.id = p.category_id
                GROUP BY c.id, s.name, s.id
                ORDER BY c.name ASC";
        return $this->query($sql);
    }

    public function forceDelete($id)
    {
        $sql = "UPDATE products SET category_id = NULL WHERE category_id = ?";
        $this->query($sql, [$id]);
        $this->delete($id);
    }

    private function ensureSupplierColumn(): void
    {
        try {
            $db = $this->getDb();
            // Cek apakah kolom sudah ada
            $cols = $db->query("SHOW COLUMNS FROM categories LIKE 'supplier_id'")->fetchAll();
            if (empty($cols)) {
                $db->exec("ALTER TABLE categories ADD COLUMN supplier_id INT(11) NULL DEFAULT NULL AFTER description");
                $db->exec("ALTER TABLE categories ADD CONSTRAINT fk_cat_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL");
            }
        } catch (\Exception $e) {
            // Abaikan jika gagal (misalnya FK sudah ada)
        }
    }
}