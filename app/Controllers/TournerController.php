<?php
namespace App\Controllers;

use App\Models\EtudiantModel;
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
