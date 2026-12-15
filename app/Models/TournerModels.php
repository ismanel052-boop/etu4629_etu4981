<?php
namespace App\Models;
use PDO;
class TournerModels{
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function aChangementMotoEnCours(int $idLivreur,int $idMoto,string $dateDebut,string $dateFin): bool {
    $sql = 'SELECT COUNT(*)
            FROM tourner
            WHERE id_livreur = :id_livreur
              AND id_moto != :id_moto
              AND date_debut < :date_fin
              AND date_fin > :date_debut';

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id_livreur' => $idLivreur,
        ':id_moto'    => $idMoto,
        ':date_debut' => $dateDebut,
        ':date_fin'   => $dateFin,
    ]);

    return (int) $stmt->fetchColumn() > 0;
}
public function create(array $data): bool
{
    $idLivreur = (int) ($data['id_livreur'] );
    $idMoto    = (int) ($data['id_moto'] );
    $idzone = (int) ($data['id_zone'] );
    $iddepot = (int) ($data['id_depot'] );

    if ($this->aChangementMotoEnCours($idLivreur, $idMoto, (string) $data['date_debut'], (string) $data['date_fin'])) {
        return false;
    }

    $sql = 'INSERT INTO tourner (date_debut, date_fin, id_livreur, id_moto, recette, carburant, id_zone ,id_depot)
            VALUES (:date_debut, :date_fin, :id_livreur, :id_moto, :recette, :carburant, :id_zone , :id_depot)';

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':date_debut' => $data['date_debut'],
        ':date_fin'   => $data['date_fin'],
        ':id_livreur' => $idLivreur,
        ':id_moto'    => $idMoto,
        ':id_zone' => $idzone,
        ':id_depot'    => $iddepot,
        ':recette'    => $data['recette'],
        ':carburant'  => $data['carburant'],
    ]);
}
}
