<?php
// createOrder_simple.php

declare(strict_types=1);

const ORDERS_DIR = __DIR__ . '/../../onlineOrders';
const IVA = 1.21;

// Set response type to plain text
header('Content-Type: text/plain; charset=utf-8');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Use POST to create orders');
}

// Ensure orders directory exists
if (!is_dir(ORDERS_DIR)) @mkdir(ORDERS_DIR, 0755, true);

// Use writable directory or temp if not writable
$dir = is_writable(ORDERS_DIR) ? ORDERS_DIR : sys_get_temp_dir() . '/ecommerce_onlineOrders';
if (!is_dir($dir)) @mkdir($dir, 0755, true);
$file = $dir . '/onlineOrders.db';

// Get POST data
$id = trim($_POST['id'] ?? '');
$name = trim($_POST['name'] ?? '');
if ($id === '' || $name === '') die('Missing fields: id and name.');

// Calculate total including IVA
$total = 0.0;
for ($i = 1; $i <= 4; $i++) {
    $price = (float)($_POST["product$i"] ?? 0);
    $qty   = (int)($_POST["qty$i"] ?? 0);
    $total += $price * $qty;
}
$totalIVA = $total * IVA;

// Load previous orders
$orders = file_exists($file) ? unserialize(file_get_contents($file)) : [];
if (!is_array($orders)) $orders = [];

// Add new order
$orders[] = [
    'id' => $id,
    'name' => $name,
    'address' => trim($_POST['address'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'phone' => trim($_POST['phone'] ?? ''),
    'totalIVA' => $totalIVA,
    'created' => date('c'),
    'via' => 'POST',
];

// Save orders
if (file_put_contents($file, serialize($orders), LOCK_EX) === false) {
    die('Error saving order.');
}

// Output result
echo "Order saved! Total includes IVA: " . number_format($totalIVA, 2) . " €";
?>
