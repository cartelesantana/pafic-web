<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Data\PaficData;

final class AccueilController
{
    public function index(): void
    {
        $navigation = PaficData::getNavigation();
        $secteurs   = PaficData::getSecteurs();
        $unites     = PaficData::getUnites();

        require dirname(__DIR__, 2) . '/templates/accueil.php';
    }
}