<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Data/PaficData.php';
require_once dirname(__DIR__) . '/app/Controllers/AccueilController.php';

$controller = new \App\Controllers\AccueilController();
$controller->index();