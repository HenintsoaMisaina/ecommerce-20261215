<?php

namespace app\models;

use PDO;

class categories
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function liste_categories(): array
    {
        return $this->db->query('SELECT * FROM categories')->fetchAll();
    }

}