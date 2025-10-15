<?php
// createOrder_simple.php

declare(strict_types=1);

const ORDERS_DIR = __DIR__ . '/../../onlineOrders';
const ORDERS_FILE = ORDERS_DIR . '/onlineOrders.db';
const IVA = 1.21;

$header('Content-Type: text/plain; charset=utf-8');

header('Content-Type: text/plain; charset=utf-8');

// Enforce HTTP method: POST required for creating orders
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'POST') {
    http_response_code(405);
    die('Use POST to create orders');
}

// Crear carpeta si no existe
if (!is_dir(ORDERS_DIR)) @mkdir(ORDERS_DIR, 0755, true);

// Si no se puede escribir, usar carpeta temporal
$dir = is_writable(ORDERS_DIR) ? ORDERS_DIR : sys_get_temp_dir() . '/ecommerce_onlineOrders';
if (!is_dir($dir)) @mkdir($dir, 0755, true);
$file = $dir . '/onlineOrders.db';

// Obtener datos (POST only)
$data = $_POST;
$id = trim($data['id'] ?? '');
$name = trim($data['name'] ?? '');
if ($id === '' || $name === '') die('Faltan campos: id y name.');

// Calcular total + IVA
$total = 0.0;
for ($i = 1; $i <= 4; $i++) {
    $p = (float)($data["product$i"] ?? 0);
    $q = (int)($data["qty$i"] ?? 0);
    $total += $p * $q;
}
$totalIVA = $total * IVA;

// Cargar pedidos anteriores
$orders = file_exists($file) ? unserialize(file_get_contents($file)) : [];
if (!is_array($orders)) $orders = [];

// Añadir nuevo pedido
$orders[] = [
    'id' => $id,
    'name' => $name,
    'address' => trim($data['address'] ?? ''),
    'email' => trim($data['email'] ?? ''),
    'phone' => trim($data['phone'] ?? ''),
    'totalIVA' => $totalIVA,
    'created' => date('c'),
    'via' => $method,
];

// Guardar
if (file_put_contents($file, serialize($orders), LOCK_EX) === false)
    die('Error saving order.');

// Mostrar resultado
echo "Order saved! Total includes IVA: " . number_format($totalIVA, 2) . " €";
?>
