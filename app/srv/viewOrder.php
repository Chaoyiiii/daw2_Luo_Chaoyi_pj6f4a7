<?php
$primaryFile = __DIR__ . "/../../onlineOrders/onlineOrders.db";

// If primary file doesn't exist or can't be read, try the temp fallback used by createOrder.php
function resolve_readable_orders_file(string $primaryFile): string
{
  if (is_readable($primaryFile)) return $primaryFile;
  $tempBase = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'ecommerce_onlineOrders';
  $tempFile = $tempBase . DIRECTORY_SEPARATOR . 'onlineOrders.db';
  if (is_readable($tempFile)) return $tempFile;
  return $primaryFile; // fallback (will produce not found message)
}

$file = resolve_readable_orders_file($primaryFile);
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
  http_response_code(405);
  die("Use GET method");
}
if (!file_exists($file)) {
  http_response_code(404);
  die("No orders yet.");
}

$id = $_GET['id'] ?? '';
$contents = file_get_contents($file);
$orders = [];
if ($contents !== false && strlen($contents) > 0) {
  $un = @unserialize($contents);
  if ($un !== false && is_array($un)) $orders = $un;
}

foreach ($orders as $o) {
  if (($o['id'] ?? '') === $id) {
    header('Content-Type: text/plain; charset=utf-8');
    $idOut = htmlspecialchars($o['id'] ?? '');
    $nameOut = htmlspecialchars($o['name'] ?? '');
    $addrOut = htmlspecialchars($o['address'] ?? '');
    $emailOut = htmlspecialchars($o['email'] ?? '');
    $phoneOut = htmlspecialchars($o['phone'] ?? '');
    $totalOut = number_format($o['totalIVA'] ?? 0, 2);
    $createdOut = htmlspecialchars($o['created'] ?? '');
    $viaOut = htmlspecialchars($o['via'] ?? '');
    echo "Order ID: {$idOut}\n";
    echo "Name: {$nameOut}\n";
    if ($addrOut !== '') echo "Address: {$addrOut}\n";
    if ($emailOut !== '') echo "Email: {$emailOut}\n";
    if ($phoneOut !== '') echo "Phone: {$phoneOut}\n";
    echo "Total: {$totalOut} €\n";
    if ($createdOut !== '') echo "Created: {$createdOut}\n";
    if ($viaOut !== '') echo "Via: {$viaOut}\n";
    exit;
  }
}
http_response_code(404);
echo "Order not found.";
?>
