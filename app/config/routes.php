<?php
use App\Controllers\TournerController;
 
// Publiques
Flight::route('GET /',   [TournerController::class, 'index']);
Flight::route('GET /form',                  [TournerController::class,'form']);

// Protégées (connexion requise)
/*Flight::group('', function () {
    Flight::route('GET /',                      [TournerController::class, 'index']);
    Flight::route('GET /form',                  [TournerController::class,'form']);
    
});*/