<?php
namespace App\Models;
use PD0;
class TournerModels{
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO tourner (date_debut, date_fin, recette, carburant)
                VALUES (:date_debut, :date_fin, :recette, :carburant)';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':date_debut' => $data['date_debut'],
            ':date_fin'   => $data['date_fin'],
            ':recette'    => $data['recette'],
            ':carburant'  => $data['carburant'],
        ]);
    }
}
