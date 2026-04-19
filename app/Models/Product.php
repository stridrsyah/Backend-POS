<?php


class Product extends Model
{
    protected string $table = 'products';

    public function getAllWithRelations()
    {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                ORDER BY s.name ASC, p.name ASC";
        return $this->query($sql);
    }

    public function getByBarcode($barcode)
    {
        $sql = "SELECT p.*, c.name as category_name
                FROM products p LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.barcode = ? AND p.is_active = 1";
        $result = $this->query($sql, [$barcode]);
        return !empty($result) ? $result[0] : null;
    }

    public function searchProducts($keyword)
    {
        $sql = "SELECT p.*, c.name as category_name
                FROM products p LEFT JOIN categories c ON p.category_id = c.id
                WHERE (p.name LIKE ? OR p.barcode LIKE ?) AND p.is_active = 1 LIMIT 20";
        $k = "%{$keyword}%";
        return $this->query($sql, [$k, $k]);
    }

    public function getAllByOwner(int $ownerId): array
    {
        $stmt = db()->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.owner_id = ? AND p.is_active = 1 ORDER BY p.name");
        $stmt->execute([$ownerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cari produk by nama ATAU barcode (untuk search bar POS)
     * Mendukung input angka (barcode) maupun teks (nama produk)
     */
    public function searchByNameOrBarcode($keyword)
    {
        $k = "%{$keyword}%";
        $sql = "SELECT p.*, c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1
                  AND (
                    p.name    LIKE ?
                    OR p.barcode LIKE ?
                    OR p.code    LIKE ?
                  )
                ORDER BY
                  CASE WHEN p.barcode = ? THEN 0
                       WHEN p.barcode LIKE ? THEN 1
                       ELSE 2 END,
                  p.name ASC
                LIMIT 30";
        return $this->query($sql, [$k, $k, $k, $keyword, $k]);
    }

    public function updateStock($productId, $quantity)
    {
        return $this->execute("UPDATE products SET stock = stock + ? WHERE id = ?", [$quantity, $productId]);
    }

    public function getLowStock()
    {
        $sql = "SELECT p.*, c.name as category_name
                FROM products p LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.stock <= p.min_stock ORDER BY p.stock ASC";
        return $this->query($sql);
    }

    public function getActiveProducts()
    {
        $sql = "SELECT p.*, c.name as category_name
                FROM products p LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 ORDER BY p.name ASC";
        return $this->query($sql);
    }

    /**
     * Get products sold grouped by supplier with price per unit
     */
    public function getSoldBySupplier($startDate, $endDate)
    {
        $sql = "SELECT
                    COALESCE(s.name, 'Tanpa Supplier') as supplier_name,
                    p.name as product_name,
                    p.unit,
                    p.selling_price as price,
                    COALESCE(u.name, 'Unknown') as cashier_name,
                    SUM(td.quantity) as total_qty,
                    SUM(td.subtotal) as total_revenue
                FROM transaction_details td
                JOIN products p ON td.product_id = p.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                JOIN transactions t ON td.transaction_id = t.id
                LEFT JOIN users u ON t.user_id = u.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?
                GROUP BY s.name, p.id, p.name, p.unit, p.selling_price, u.id, u.name
                ORDER BY s.name ASC, u.name ASC, total_qty DESC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getTopProducts($startDate, $endDate, $limit = 50)
    {
        $sql = "SELECT
                    p.id,
                    p.name,
                    p.name as product_name,
                    p.unit,
                    p.selling_price,
                    c.name as category_name,
                    SUM(td.quantity) as total_qty,
                    SUM(td.subtotal) as total_revenue
                FROM transaction_details td
                JOIN products p ON td.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                JOIN transactions t ON td.transaction_id = t.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?
                GROUP BY p.id, p.name, p.unit, p.selling_price, c.name
                ORDER BY total_qty DESC
                LIMIT ?";
        return $this->query($sql, [$startDate, $endDate, $limit]);
    }
}