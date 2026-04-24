<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$bannersFile = __DIR__ . '/data/banners.json';

if (file_exists($bannersFile)) {
    $banners = json_decode(file_get_contents($bannersFile), true) ?: [];
    echo json_encode($banners);
} else {
    echo json_encode([]);
}
?>