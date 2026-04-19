<?php


class Promo extends Model
{
    protected string $table = 'promos';

    public function getActive()
    {
        $sql = "SELECT * FROM promos 
                WHERE is_active = 1 
                  AND (start_date IS NULL OR start_date <= CURDATE())
                  AND (end_date IS NULL OR end_date >= CURDATE())
                ORDER BY created_at DESC";
        return $this->query($sql);
    }

    public function getAll()
    {
        $sql = "SELECT * FROM promos ORDER BY created_at DESC";
        return $this->query($sql);
    }

    public function findByCode($code)
    {
        $sql = "SELECT * FROM promos 
                WHERE code = ? AND is_active = 1
                  AND (start_date IS NULL OR start_date <= CURDATE())
                  AND (end_date IS NULL OR end_date >= CURDATE())
                LIMIT 1";
        $result = $this->query($sql, [strtoupper(trim($code))]);
        return $result[0] ?? null;
    }
}
