<?php
namespace App\Models;
use PDO;
class MotoModels 
{
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    function getListMoto():array
    {
        return $this->db->query('SELECT * FROM moto ')->fetchAll();
    }   
}