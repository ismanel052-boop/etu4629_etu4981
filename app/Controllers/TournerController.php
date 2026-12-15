<?php
namespace App\Controllers;
use App\Models\LivreurModels;
use App\Models\MotoModels;
use App\Models\TournerModels;
use App\Models\DepotModels;
use App\Models\ZoneLivraisonModels;
use DateTimeImmutable;
use Flight;

class TournerController
{
    public function form():void 
    {
        $model = new LivreurModels(Flight::db());
        $modele = new MotoModels(Flight::db());
        $tourner = new TournerModels(Flight::db());
        $zone = new ZoneLivraisonModels(Flight::db());
        $depot = new DepotModels(Flight::db());
        $nzone = $zone->getListZone();
        $ndepot = $depot->getListDepot();
        $tournees = $model->getListLivreur();
        $tour = $modele -> getListMoto();
        Flight::render('form.php',['livreur' =>$tournees , 'moto' => $tour , 'depot' =>$ndepot , 'zone' => $nzone]);        
    }
    public function index():void 
    {
        Flight::render("index.php");
    }
    public function insert(): void
    {
        $req = Flight::request()->data;

        $idLivreur  = (int) ($req->livreur );
        $idMoto     = (int) ($req->moto );
        $dateDebut  = trim((string) ($req->dated));
        $dateFin    = trim((string) ($req->datef ));
        $recette    = (int) ($req->recette);
        $carburant  = (float) ($req->carburant);
        $idzone = (int) ($req->zone);
        $iddepot = (int) ($req->depot);

        if ($idLivreur <= 0 || $idMoto <= 0 || $dateDebut === ''|| $dateFin === '' ) {
            Flight::halt(400, 'Veuillez remplir tous les champs obligatoires.');
        }

        // Normaliser si datetime-local envoie "2026-12-14T18:30"
        $dateDebutSql = str_replace('T', ' ', $dateDebut);
        $dateFinSql   = str_replace('T', ' ', $dateFin);

        $dtDebut = DateTimeImmutable::createFromFormat('Y-m-d H:i', $dateDebutSql)
            ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $dateDebutSql);
        $dtFin = DateTimeImmutable::createFromFormat('Y-m-d H:i', $dateFinSql)
            ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $dateFinSql);

        if (!$dtDebut || !$dtFin) {
            Flight::halt(400, 'Format de date invalide.');
        }

        if ($dtFin <= $dtDebut) {
            Flight::halt(400, 'Erreur : la date de fin doit être postérieure à la date de début.');
        }

        $model = new TournerModels(Flight::db());

        if ($model->aChangementMotoEnCours(
            $idLivreur,
            $idMoto,
            $dtDebut->format('Y-m-d H:i:s'),
            $dtFin->format('Y-m-d H:i:s')
        )) {
            Flight::halt(400, 'Erreur : ce livreur utilise déjà une autre moto sur cette période.');
        }

        $created = $model->create([
            'date_debut' => $dtDebut->format('Y-m-d H:i:s'),
            'date_fin'   => $dtFin->format('Y-m-d H:i:s'),
            'id_livreur' => $idLivreur,
            'id_moto'    => $idMoto,
            'id_zone' => $idzone,
            'id_depot' =>  $iddepot,
            'recette'    => $recette,
            'carburant'  => $carburant,
        ]);

        if (!$created) {
            Flight::halt(500, "Erreur lors de l'enregistrement de la tournée.");
        }

        Flight::redirect('/');
    }

    
}

?>