<?php
// Қоғамдық тауар тізімі (JSON): data/products.json, болмаса seed.json
require __DIR__ . '/catalog.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
echo json_encode(['products' => nm_public_products(__DIR__)], JSON_UNESCAPED_UNICODE);
