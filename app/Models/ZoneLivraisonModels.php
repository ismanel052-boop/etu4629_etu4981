<?php
namespace App\Models;
use PDO;
class ZoneLivraisonModels
{
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    function getListZone():array
    {
        return $this->db->query('SELECT * FROM zone ')->fetchAll();
    }
}