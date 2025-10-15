<?php
// allOrders.php 

declare(strict_types=1);

// Path to primary orders file
$primaryFile = __DIR__ . "/../../onlineOrders/onlineOrders.db";

/**
 * Return a readable orders file path
 * Fallback to temp folder if primary file not readable
 */
function resolve_readable_orders_file(string $primaryFile): string {
    if (is_readable($primaryFile)) return $primaryFile;
    $tempFile = sys_get_temp_dir() . '/ecommerce_onlineOrders/onlineOrders.db';
    return is_readable($tempFile) ? $tempFile : $primaryFile;
}

// Get the file to read
$file = resolve_readable_orders_file($primaryFile);
?>
<!doctype html>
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
// Load and display orders
if (!file_exists($file) || filesize($file) === 0) {
    echo "<p class=\"muted\">No orders yet.</p>";
} else {
    $orders = @unserialize(file_get_contents($file));
    if (!is_array($orders) || empty($orders)) {
        echo "<p class=\"muted\">No orders yet.</p>";
    } else {
        foreach ($orders as $order) {
            $id = htmlspecialchars($order['id'] ?? '');
            $name = htmlspecialchars($order['name'] ?? '');
            $total = number_format($order['totalIVA'] ?? 0, 2);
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
