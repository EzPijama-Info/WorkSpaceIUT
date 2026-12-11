<?php

namespace App\R301\Controller;

use App\Models\Espace;
use Config\Database;

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../models/Espace.php';

class homeController {
    public function home()
    {
        $modeleEspace = new Espace((new Database())->getConnection());
        $espaces = $modeleEspace->tous();
        $capaciteMax = $modeleEspace->capaciteMax();
        $tarifMax = $modeleEspace->tarifHoraireMax();
        require __DIR__ . '/../views/home.php';
    }
}
