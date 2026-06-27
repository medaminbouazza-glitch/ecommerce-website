<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CHRONOS – Luxury Timepieces</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- Flying cart animation element -->
<div id="fly-item" class="fly-item"></div>

<!-- Cart sidebar overlay -->
<div id="cart-overlay" class="cart-overlay"></div>
<aside id="cart-sidebar" class="cart-sidebar">
  <div class="cart-sidebar-header">
    <h3>Your Cart</h3>
    <button id="close-cart" class="close-cart">&times;</button>
  </div>
  <div id="cart-sidebar-items" class="cart-sidebar-items">
    <p class="cart-empty-msg">Your cart is empty.</p>
  </div>
  <div class="cart-sidebar-footer">
    <div class="cart-total-row">
      <span>Total</span>
      <span id="cart-sidebar-total">$0.00</span>
    </div>
    <a href="index.php?page=cart" class="btn btn-gold btn-full">View Cart</a>
    <a href="index.php?page=checkout" class="btn btn-outline btn-full">Checkout</a>
  </div>
</aside>

<!-- Notification toast -->
<div id="toast" class="toast"></div>

<!-- ── NAVBAR ─────────────────────────────────────── -->
<header class="navbar">
  <a href="index.php" class="navbar-brand">CHRONOS</a>

  <nav class="navbar-nav">
    <a href="index.php" class="nav-link <?= ($page==='home'?'active':'') ?>">Collection</a>
    <a href="index.php?page=orders" class="nav-link">My Orders</a>
    <?php if (isAdmin()): ?>
    <a href="admin/index.php" class="nav-link nav-link-admin">Admin ↗</a>
    <?php endif; ?>
  </nav>

  <div class="navbar-actions">
    <?php if (isLoggedIn()): ?>
      <span class="nav-user">Hello, <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></span>
      <a href="index.php?page=logout" class="btn btn-ghost btn-sm">Logout</a>
    <?php else: ?>
      <a href="index.php?page=login"  class="btn btn-ghost btn-sm">Login</a>
      <a href="index.php?page=signup" class="btn btn-gold  btn-sm">Sign Up</a>
    <?php endif; ?>

    <button id="cart-btn" class="cart-btn" title="Cart">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
      <span id="cart-count" class="cart-count">0</span>
    </button>

    <button class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="mobile-nav" id="mobile-nav">
  <a href="index.php">Collection</a>
  <a href="index.php?page=orders">My Orders</a>
  <?php if (isLoggedIn()): ?>
    <a href="index.php?page=logout">Logout</a>
  <?php else: ?>
    <a href="index.php?page=login">Login</a>
    <a href="index.php?page=signup">Sign Up</a>
  <?php endif; ?>
</div>

<main class="main-content">
