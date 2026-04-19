<?php


class StockIn extends Model
{
    protected string $table = 'stock_in';

    public function getAllWithRelations()
    {
        $sql = "SELECT si.*, 
                    p.name as product_name, p.unit,
                    s.name as supplier_name,
                    u.name as user_name
                FROM stock_in si
                LEFT JOIN products p ON si.product_id = p.id
                LEFT JOIN suppliers s ON si.supplier_id = s.id
                LEFT JOIN users u ON si.created_by = u.id
                ORDER BY si.created_at DESC";
        return $this->query($sql);
    }

    public function getByDateRange($startDate, $endDate)
    {
        $sql = "SELECT si.*,
                    p.name as product_name, p.unit,
                    s.name as supplier_name,
                    u.name as user_name
                FROM stock_in si
                LEFT JOIN products p ON si.product_id = p.id
                LEFT JOIN suppliers s ON si.supplier_id = s.id
                LEFT JOIN users u ON si.created_by = u.id
                WHERE DATE(si.created_at) BETWEEN ? AND ?
                ORDER BY si.created_at DESC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getTotalCostByDate($startDate, $endDate)
    {
        $sql = "SELECT COALESCE(SUM(total_cost), 0) as total
                FROM stock_in
                WHERE DATE(created_at) BETWEEN ? AND ?";
        $result = $this->query($sql, [$startDate, $endDate]);
        return $result[0]['total'] ?? 0;
    }
}
