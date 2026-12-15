<?php
namespace App\Models;
use PDO;
class LivreurModels
{
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    function getListLivreur():array
    {
        return $this->db->query('SELECT * FROM livreur ')->fetchAll();
    }

}