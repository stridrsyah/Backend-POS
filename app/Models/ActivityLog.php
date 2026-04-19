<?php


class ActivityLog extends Model
{
    protected string $table = 'activity_logs';

    public function log($userId, $userName, $userRole, $action, $module, $description = '')
    {
        $data = [
            'user_id'     => $userId,
            'user_name'   => $userName,
            'user_role'   => $userRole,
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
            'user_agent'  => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            'created_at'  => date('Y-m-d H:i:s')
        ];
        try { $this->create($data); } catch (Exception $e) { /* Jangan gagalkan request utama */ }
    }

    public function getAll($limit = 200, $offset = 0)
    {
        $sql = "SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT ? OFFSET ?";
        return $this->query($sql, [$limit, $offset]);
    }

    public function getByUser($userId, $limit = 100)
    {
        $sql = "SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
        return $this->query($sql, [$userId, $limit]);
    }

    public function getByDateRange($startDate, $endDate, $module = null)
    {
        if ($module) {
            $sql = "SELECT * FROM activity_logs WHERE DATE(created_at) BETWEEN ? AND ? AND module = ? ORDER BY created_at DESC";
            return $this->query($sql, [$startDate, $endDate, $module]);
        }
        $sql = "SELECT * FROM activity_logs WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at DESC";
        return $this->query($sql, [$startDate, $endDate]);
    }

    public function getSummary($startDate, $endDate)
    {
        $sql = "SELECT user_name, user_role, module, COUNT(*) as total
                FROM activity_logs
                WHERE DATE(created_at) BETWEEN ? AND ?
                GROUP BY user_id, module
                ORDER BY user_name, module";
        return $this->query($sql, [$startDate, $endDate]);
    }
}
