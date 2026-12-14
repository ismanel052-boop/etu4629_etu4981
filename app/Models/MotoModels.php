<?php
namespace App\Models;
use PD0;
class MotoModel 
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