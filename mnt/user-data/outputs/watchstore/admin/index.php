<?php
// ============================================================
//  admin/index.php  –  Admin dashboard router
// ============================================================
require_once '../config.php';
startSession();
requireAdmin();

$page = $_GET['page'] ?? 'dashboard';
$allowedPages = ['dashboard', 'products', 'product_add', 'product_edit', 'product_delete',
                 'users', 'user_delete', 'orders', 'logout'];

if (!in_array($page, $allowedPages)) $page = 'dashboard';

include 'templates/admin_header.php';

switch ($page) {
    case 'dashboard':      include 'pages/dashboard.php';      break;
    case 'products':       include 'pages/products.php';       break;
    case 'product_add':    include 'pages/product_add.php';    break;
    case 'product_edit':   include 'pages/product_edit.php';   break;
    case 'product_delete': include 'pages/product_delete.php'; break;
    case 'users':          include 'pages/users.php';          break;
    case 'user_delete':    include 'pages/user_delete.php';    break;
    case 'orders':         include 'pages/orders.php';         break;
    case 'logout':
        session_destroy();
        header('Location: ../index.php');
        exit;
}

include 'templates/admin_footer.php';
