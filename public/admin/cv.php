<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['pafic_admin_id'])) {
    http_response_code(403);
    exit('Accès interdit.');
}

$root = dirname(__DIR__, 2);
require_once $root . '/app/Config/Database.php';
require_once $root . '/app/Repositories/OffreRepository.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    http_response_code(400);
    exit('Identifiant invalide.');
}

$repo = new \App\Repositories\OffreRepository();
$candidature = $repo->findCandidatureById($id);
if (!$candidature || empty($candidature['cv_fichier'])) {
    http_response_code(404);
    exit('CV introuvable.');
}

$safeName = basename((string) $candidature['cv_fichier']);
$baseDir  = realpath($root . '/storage/candidatures');
$fullPath = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $safeName) : false;

if ($baseDir === false || $fullPath === false || !str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) || !is_file($fullPath)) {
    http_response_code(404);
    exit('Fichier absent sur le disque.');
}

$ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
$mimeMap = [
    'pdf'  => 'application/pdf',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];
$mime = $mimeMap[$ext] ?? 'application/octet-stream';

$forceDownload = isset($_GET['download']) && $_GET['download'] === '1';
$disposition   = ($forceDownload || $ext !== 'pdf') ? 'attachment' : 'inline';

header('Content-Type: ' . $mime);
header('Content-Disposition: ' . $disposition . '; filename="' . rawurlencode($safeName) . '"');
header('Content-Length: ' . (string) filesize($fullPath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store, max-age=0');

readfile($fullPath);
exit;