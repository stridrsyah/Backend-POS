<?php


class Customer extends Model
{
    protected string $table = 'customers';

    /**
     * Get customer with transaction count
     * ✅ FIX: Explicit column list untuk kompatibilitas MySQL ONLY_FULL_GROUP_BY
     */
    public function getWithTransactionCount()
    {
        $sql = "SELECT 
                    c.id,
                    c.name,
                    c.email,
                    c.phone,
                    c.address,
                    c.created_at,
                    c.updated_at,
                    COUNT(t.id) as transaction_count,
                    COALESCE(SUM(t.total), 0) as total_purchases
                FROM customers c 
                LEFT JOIN transactions t ON c.id = t.customer_id 
                GROUP BY c.id, c.name, c.email, c.phone, c.address, c.created_at, c.updated_at
                ORDER BY c.name ASC";
        return $this->query($sql);
    }

    /**
     * Get customer by phone
     */
    public function getByPhone($phone)
    {
        $sql = "SELECT * FROM customers WHERE phone = ? LIMIT 1";
        $result = $this->query($sql, [$phone]);
        return $result[0] ?? null;
    }

    /**
     * Get customer by email
     */
    public function getByEmail($email)
    {
        $sql = "SELECT * FROM customers WHERE email = ? LIMIT 1";
        $result = $this->query($sql, [$email]);
        return $result[0] ?? null;
    }

    /**
     * Search customers by name or phone
     */
    public function search($keyword)
    {
        $sql = "SELECT * FROM customers 
                WHERE name LIKE ? OR phone LIKE ? OR email LIKE ?
                ORDER BY name ASC";
        $searchTerm = "%{$keyword}%";
        return $this->query($sql, [$searchTerm, $searchTerm, $searchTerm]);
    }

    /**
     * Get single customer with transaction stats
     */
    public function getWithStats($customerId)
    {
        $sql = "SELECT 
                    c.*,
                    COUNT(t.id) as transaction_count,
                    COALESCE(SUM(t.total), 0) as total_purchases,
                    MAX(t.transaction_date) as last_transaction_date
                FROM customers c 
                LEFT JOIN transactions t ON c.id = t.customer_id 
                WHERE c.id = ?
                GROUP BY c.id, c.name, c.email, c.phone, c.address, c.created_at, c.updated_at";
        $result = $this->query($sql, [$customerId]);
        return $result[0] ?? null;
    }

    /**
     * Debug: Check if transactions table has customer_id properly set
     */
    public function debugTransactionLinks()
    {
        $sql = "SELECT 
                    COUNT(*) as total_transactions,
                    COUNT(customer_id) as transactions_with_customer,
                    COUNT(CASE WHEN customer_id IS NULL THEN 1 END) as transactions_without_customer
                FROM transactions";
        return $this->query($sql)[0] ?? null;
    }
}
