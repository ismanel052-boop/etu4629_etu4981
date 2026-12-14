<?php
namespace App\Controllers;
use App\Models\LivreurModel;
use App\Models\MotoModel;
use App\Models\TournerModel;
use Flight;

class TournerController
{
    public function form():void 
    {
        
        Flight::render('form.php');        
    }
    public function index():void 
    {
        Flight::render("index.php");
    }
    
}
?>