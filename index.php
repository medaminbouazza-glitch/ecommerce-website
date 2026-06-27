<?php
// ============================================================
//  index.php  –  Front controller / router
// ============================================================
require_once 'config.php';
startSession();

$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'product', 'login', 'signup', 'logout', 'cart', 'checkout', 'orders', 'profile'];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

include 'templates/header.php';

switch ($page) {
    case 'home':     include 'pages/home.php';     break;
    case 'product':  include 'pages/product.php';  break;
    case 'login':    include 'pages/login.php';    break;
    case 'signup':   include 'pages/signup.php';   break;
    case 'logout':   include 'pages/logout.php';   break;
    case 'cart':     include 'pages/cart.php';     break;
    case 'checkout': include 'pages/checkout.php'; break;
    case 'orders':   include 'pages/orders.php';   break;
    case 'profile':  include 'pages/profile.php';  break;
}

include 'templates/footer.php';
