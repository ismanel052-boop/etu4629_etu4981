<?php
namespace App\Models;
use PD0;
class LivreurModel 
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