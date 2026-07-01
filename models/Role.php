<?php

class Role extends BaseModel
{
    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM roles ORDER BY id ASC');
        return $stmt->fetchAll();
    }
}
