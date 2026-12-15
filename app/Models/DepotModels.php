<?php
namespace App\Models;
use PDO;
class DepotModels
{
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    function getListDepot():array
    {
        return $this->db->query('SELECT * FROM depot ')->fetchAll();
    }

}