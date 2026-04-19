<?php


class Supplier extends Model
{
    protected string $table = 'suppliers';

    public function getWithProductCount()
    {
        $sql = "SELECT s.*, COUNT(p.id) as product_count 
                FROM suppliers s 
                LEFT JOIN products p ON s.id = p.supplier_id 
                GROUP BY s.id 
                ORDER BY s.name ASC";
        return $this->query($sql);
    }
}
