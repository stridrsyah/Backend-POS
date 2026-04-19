<?php


class Transaction extends Model {
    protected string $table = 'transactions';
    
    public function generateInvoiceNumber() {
        $date = date('Ymd');
        $sql = "SELECT COUNT(*) as count FROM transactions WHERE DATE(transaction_date) = CURDATE()";
        $result = $this->query($sql);
        $count = $result[0]['count'] + 1;
        return 'INV-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
    
    public function getAllWithRelations() {
        $sql = "SELECT t.*, u.name as cashier_name, c.name as customer_name 
                FROM transactions t 
                LEFT JOIN users u ON t.user_id = u.id 
                LEFT JOIN customers c ON t.customer_id = c.id 
                ORDER BY t.transaction_date DESC";
        return $this->query($sql);
    }
    
    public function getDetails($transactionId) {
        $sql = "SELECT td.*, p.name as product_name 
                FROM transaction_details td 
                LEFT JOIN products p ON td.product_id = p.id 
                WHERE td.transaction_id = ?";
        return $this->query($sql, [$transactionId]);
    }
    
    public function createWithDetails($transactionData, $details) {
        try {
            $this->db->beginTransaction();

            // ── Validasi stok sebelum proses (langsung via SQL) ──
            foreach ($details as $d) {
                $chk = $this->db->prepare("SELECT name, stock FROM products WHERE id = ?");
                $chk->execute([$d['product_id']]);
                $prod = $chk->fetch(PDO::FETCH_ASSOC);
                if (!$prod) {
                    throw new Exception('Produk "' . htmlspecialchars($d['product_name']) . '" tidak ditemukan di database.');
                }
                if ((int)$prod['stock'] <= 0) {
                    throw new Exception('Stok "' . $prod['name'] . '" sudah habis, transaksi dibatalkan.');
                }
                if ((int)$prod['stock'] < (int)$d['quantity']) {
                    throw new Exception('Stok "' . $prod['name'] . '" tidak cukup. Tersedia: ' . $prod['stock'] . ', diminta: ' . $d['quantity'] . '.');
                }
            }

            // Create transaction
            $transactionId = $this->create($transactionData);
            
            // Create transaction details and update stock
            foreach ($details as $detail) {
                $detailData = [
                    'transaction_id' => $transactionId,
                    'product_id' => $detail['product_id'],
                    'product_name' => $detail['product_name'],
                    'quantity' => $detail['quantity'],
                    'price' => $detail['price'],
                    'subtotal' => $detail['subtotal'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $sql = "INSERT INTO transaction_details (transaction_id, product_id, product_name, quantity, price, subtotal, created_at, updated_at) 
                        VALUES (:transaction_id, :product_id, :product_name, :quantity, :price, :subtotal, :created_at, :updated_at)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute($detailData);
                
                // Update product stock
                $updateStockSql = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $this->execute($updateStockSql, [$detail['quantity'], $detail['product_id']]);
                
                // Record stock movement
                $stockMovement = [
                    'product_id' => $detail['product_id'],
                    'user_id' => $transactionData['user_id'],
                    'type' => 'out',
                    'quantity' => $detail['quantity'],
                    'reference' => $transactionData['invoice_number'],
                    'notes' => 'Penjualan',
                    'movement_date' => $transactionData['transaction_date'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $stockSql = "INSERT INTO stock_movements (product_id, user_id, type, quantity, reference, notes, movement_date, created_at, updated_at) 
                            VALUES (:product_id, :user_id, :type, :quantity, :reference, :notes, :movement_date, :created_at, :updated_at)";
                $stmt = $this->db->prepare($stockSql);
                $stmt->execute($stockMovement);
            }
            
            $this->db->commit();
            return $transactionId;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function getTodayTransactions() {
        $sql = "SELECT * FROM transactions WHERE DATE(transaction_date) = CURDATE()";
        return $this->query($sql);
    }
    
    public function getTodayRevenue() {
        $sql = "SELECT SUM(total) as revenue FROM transactions WHERE DATE(transaction_date) = CURDATE()";
        $result = $this->query($sql);
        return $result[0]['revenue'] ?? 0;
    }
    
    public function getMonthlyRevenue() {
        $sql = "SELECT SUM(total) as revenue FROM transactions WHERE MONTH(transaction_date) = MONTH(CURDATE()) AND YEAR(transaction_date) = YEAR(CURDATE())";
        $result = $this->query($sql);
        return $result[0]['revenue'] ?? 0;
    }
    
    public function getSalesByDate($startDate, $endDate) {
        $sql = "SELECT t.*, u.name as cashier_name, c.name as customer_name 
                FROM transactions t 
                LEFT JOIN users u ON t.user_id = u.id 
                LEFT JOIN customers c ON t.customer_id = c.id 
                WHERE DATE(t.transaction_date) BETWEEN ? AND ? 
                ORDER BY t.transaction_date DESC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getProfitByDate($startDate, $endDate)
    {
        // Hitung pendapatan (revenue) dan HPP (harga pokok) per transaksi
        $sql = "SELECT 
                    DATE(t.transaction_date) as tanggal,
                    COUNT(DISTINCT t.id) as jumlah_transaksi,
                    SUM(t.total) as total_pendapatan,
                    SUM(td.quantity * p.purchase_price) as total_hpp,
                    SUM(t.total) - SUM(td.quantity * p.purchase_price) as laba_kotor,
                    SUM(t.discount) as total_diskon
                FROM transactions t
                JOIN transaction_details td ON t.id = td.transaction_id
                JOIN products p ON td.product_id = p.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?
                GROUP BY DATE(t.transaction_date)
                ORDER BY tanggal ASC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getProfitSummary($startDate, $endDate)
    {
        $sql = "SELECT 
                    SUM(t.total) as total_pendapatan,
                    SUM(td.quantity * p.purchase_price) as total_hpp,
                    SUM(t.total) - SUM(td.quantity * p.purchase_price) as laba_kotor,
                    SUM(t.discount) as total_diskon,
                    COUNT(DISTINCT t.id) as jumlah_transaksi,
                    SUM(td.quantity) as total_item_terjual
                FROM transactions t
                JOIN transaction_details td ON t.id = td.transaction_id
                JOIN products p ON td.product_id = p.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?";
        $result = $this->query($sql, [$startDate, $endDate]);
        return $result[0] ?? [];
    }

    public function getProfitByProduct($startDate, $endDate)
    {
        $sql = "SELECT 
                    p.name as product_name,
                    p.unit,
                    SUM(td.quantity) as qty_terjual,
                    SUM(td.subtotal) as pendapatan,
                    SUM(td.quantity * p.purchase_price) as hpp,
                    SUM(td.subtotal) - SUM(td.quantity * p.purchase_price) as laba
                FROM transaction_details td
                JOIN products p ON td.product_id = p.id
                JOIN transactions t ON td.transaction_id = t.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?
                GROUP BY p.id, p.name, p.unit
                ORDER BY laba DESC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getDailySales($startDate, $endDate)
    {
        $sql = "SELECT
                    DATE(transaction_date) as tanggal,
                    COUNT(*) as jumlah_transaksi,
                    SUM(total) as total_penjualan,
                    SUM(discount) as total_diskon
                FROM transactions
                WHERE DATE(transaction_date) BETWEEN ? AND ?
                GROUP BY DATE(transaction_date)
                ORDER BY tanggal ASC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getSalesByCategory($startDate, $endDate)
    {
        $sql = "SELECT
                    COALESCE(c.name, 'Tanpa Kategori') as kategori,
                    SUM(td.subtotal) as total_penjualan,
                    SUM(td.quantity) as total_qty
                FROM transaction_details td
                JOIN transactions t ON td.transaction_id = t.id
                JOIN products p ON td.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?
                GROUP BY c.id, c.name
                ORDER BY total_penjualan DESC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getSalesByPaymentMethod($startDate, $endDate)
    {
        $sql = "SELECT
                    payment_method,
                    COUNT(*) as jumlah,
                    SUM(total) as total_nilai
                FROM transactions
                WHERE DATE(transaction_date) BETWEEN ? AND ?
                GROUP BY payment_method
                ORDER BY total_nilai DESC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getHourlyPattern($startDate, $endDate)
    {
        $sql = "SELECT
                    HOUR(transaction_date) as jam,
                    COUNT(*) as jumlah_transaksi,
                    SUM(total) as total_penjualan
                FROM transactions
                WHERE DATE(transaction_date) BETWEEN ? AND ?
                GROUP BY HOUR(transaction_date)
                ORDER BY jam ASC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    /**
     * Penjualan per supplier — join products.supplier_id → suppliers
     * Returns: supplier_name, total_revenue, total_qty, total_transaksi, produk (array per supplier)
     */
    public function getSalesBySupplier($startDate, $endDate)
    {
        // Ringkasan per supplier
        $sql = "SELECT
                    COALESCE(s.name, 'Tanpa Supplier') as supplier_name,
                    s.id as supplier_id,
                    COUNT(DISTINCT t.id)               as total_transaksi,
                    SUM(td.quantity)                   as total_qty,
                    SUM(td.subtotal)                   as total_revenue,
                    SUM(td.quantity * p.purchase_price) as total_hpp,
                    SUM(td.subtotal) - SUM(td.quantity * p.purchase_price) as total_profit
                FROM transaction_details td
                JOIN products p            ON td.product_id = p.id
                JOIN transactions t        ON td.transaction_id = t.id
                LEFT JOIN suppliers s      ON p.supplier_id = s.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?
                GROUP BY s.id, s.name
                ORDER BY total_revenue DESC";
        $suppliers = $this->query($sql, [$startDate, $endDate]);

        // Detail produk per supplier
        $sqlProd = "SELECT
                    COALESCE(s.name, 'Tanpa Supplier') as supplier_name,
                    s.id as supplier_id,
                    p.name  as product_name,
                    SUM(td.quantity)   as total_qty,
                    SUM(td.subtotal)   as total_revenue
                FROM transaction_details td
                JOIN products p       ON td.product_id = p.id
                JOIN transactions t   ON td.transaction_id = t.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id
                WHERE DATE(t.transaction_date) BETWEEN ? AND ?
                GROUP BY s.id, s.name, p.id, p.name
                ORDER BY supplier_name ASC, total_revenue DESC";
        $products = $this->query($sqlProd, [$startDate, $endDate]);

        // Attach produk ke masing-masing supplier
        $prodMap = [];
        foreach ($products as $p) {
            $prodMap[$p['supplier_name']][] = $p;
        }
        foreach ($suppliers as &$sup) {
            $sup['products'] = $prodMap[$sup['supplier_name']] ?? [];
        }
        return $suppliers;
    }
}