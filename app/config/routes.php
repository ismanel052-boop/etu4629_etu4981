<?php
use App\Controllers\TournerController;
 
// Publiques
Flight::route('GET /',   [TournerController::class, 'index']);
Flight::route('GET /form',                  [TournerController::class,'form']);
Flight::route('POST /tourner/save',                  [TournerController::class,'insert']);

/*Flight::group('', function () {
    Flight::route('GET /form',                      [TournerController::class, 'index']);
    Flight::route('GET /form',                  [TournerController::class,'form']);
    
});*/