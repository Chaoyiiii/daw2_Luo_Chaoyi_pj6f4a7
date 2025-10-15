<?php
$primaryFile = __DIR__ . "/../../onlineOrders/onlineOrders.db";

function resolve_readable_orders_file(string $primaryFile): string
{
  if (is_readable($primaryFile)) return $primaryFile;
  $tempBase = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'ecommerce_onlineOrders';
  $tempFile = $tempBase . DIRECTORY_SEPARATOR . 'onlineOrders.db';
  if (is_readable($tempFile)) return $tempFile;
  return $primaryFile;
}

$file = resolve_readable_orders_file($primaryFile);
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>All Orders</title>
  <link rel="stylesheet" href="../cli/styles.css">
</head>
<body>
  <header class="site-header">
    <a href="../cli/index.html" class="site-logo"><img src="../cli/logo.png" alt="logo"></a>
    <div class="site-brand">
      <p class="brand-title">All Orders</p>
      <p class="brand-sub">Saved orders</p>
    </div>
  </header>
  <main class="container">
<?php
if (!file_exists($file)){
  echo "<p class=\"muted\">No orders yet.</p>";
} else {
  $contents = file_get_contents($file);
  $orders = [];
  if ($contents !== false && strlen($contents) > 0) {
    $un = @unserialize($contents);
    if ($un !== false && is_array($un)) $orders = $un;
  }
  if (empty($orders)) {
    echo "<p class=\"muted\">No orders yet.</p>";
  } else {
    foreach ($orders as $o) {
      $id = htmlspecialchars($o['id'] ?? '');
      $name = htmlspecialchars($o['name'] ?? '');
      $total = number_format($o['totalIVA'] ?? 0, 2);
      echo "<p>ID: {$id} | Name: {$name} | Total: {$total} €</p>";
    }
  }
}
?>
    <div class="actions">
      <button class="btn" onclick="location.href='../cli/menu.html'">Back to Menu</button>
    </div>
  </main>
</body>
</html>

<?php
// EOF
?>
