<?php
if (!isset($pageTitle)) $pageTitle = 'SPORTS WORLD - COLOMPO';
if (!isset($activePage)) $activePage = '';
$menu = [
  'home' => ['Home', 'index.php'],
  'about' => ['About', 'about.php'],
  'products' => ['Products', 'products.php'],
  'contact' => ['Contact', 'contact.php'],
  'appointment' => ['Book Appointment', 'book-appointment.php'],
  'cart' => ['Cart', 'cart.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav-wrap">
    <a href="index.php" class="brand">SPW</a>
    <nav class="nav">
      <?php foreach ($menu as $key => $item): ?>
        <?php if ($key === 'cart'): ?>
          <a class="nav-link icon-link <?php echo $activePage === $key ? 'active' : ''; ?>" href="<?php echo $item[1]; ?>" aria-label="Cart" title="Cart">
            <svg class="cart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="9" cy="20" r="1.5"></circle>
              <circle cx="18" cy="20" r="1.5"></circle>
              <path d="M3 4h2l2.4 10.2a1 1 0 0 0 1 .8h8.9a1 1 0 0 0 1-.8L20 7H7"></path>
            </svg>
            <span class="sr-only">Cart</span>
          </a>
        <?php else: ?>
          <a class="nav-link <?php echo $activePage === $key ? 'active' : ''; ?>" href="<?php echo $item[1]; ?>"><?php echo $item[0]; ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main>
