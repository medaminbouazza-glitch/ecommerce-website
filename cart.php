<?php
// ============================================================
//  api/cart.php  –  Cart AJAX API
// ============================================================
require_once '../config.php';
startSession();
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Not logged in', 'redirect' => 'login']);
    exit;
}

$userId = $_SESSION['user_id'];
$db     = getDB();
$action = $_GET['action'] ?? null;

// For POST: read JSON body
$body = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true) ?? [];
    $action = $body['action'] ?? $action;
}

switch ($action) {

    // ── GET cart ──────────────────────────────────────────────
    case 'get':
        $stmt = $db->prepare("
            SELECT c.product_id, c.quantity, p.name, p.price, p.image, p.stock
            FROM cart c
            JOIN products p ON p.id = c.product_id
            WHERE c.user_id = ?
        ");
        $stmt->execute([$userId]);
        $items = $stmt->fetchAll();
        echo json_encode(['success' => true, 'items' => $items]);
        break;

    // ── ADD to cart ───────────────────────────────────────────
    case 'add':
        $productId = (int)($body['product_id'] ?? 0);
        $quantity  = max(1, (int)($body['quantity'] ?? 1));

        if (!$productId) { echo json_encode(['error' => 'Invalid product']); exit; }

        // Check stock
        $s = $db->prepare("SELECT stock FROM products WHERE id = ?");
        $s->execute([$productId]);
        $product = $s->fetch();
        if (!$product) { echo json_encode(['error' => 'Product not found']); exit; }
        if ($product['stock'] < $quantity) { echo json_encode(['error' => 'Insufficient stock']); exit; }

        // Upsert
        $stmt = $db->prepare("
            INSERT INTO cart (user_id, product_id, quantity)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE quantity = quantity + ?
        ");
        $stmt->execute([$userId, $productId, $quantity, $quantity]);
        echo json_encode(['success' => true]);
        break;

    // ── UPDATE quantity ───────────────────────────────────────
    case 'update':
        $productId = (int)($body['product_id'] ?? 0);
        $quantity  = max(1, (int)($body['quantity'] ?? 1));

        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$quantity, $userId, $productId]);
        echo json_encode(['success' => true]);
        break;

    // ── REMOVE item ───────────────────────────────────────────
    case 'remove':
        $productId = (int)($body['product_id'] ?? 0);
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        echo json_encode(['success' => true]);
        break;

    // ── CLEAR cart ────────────────────────────────────────────
    case 'clear':
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Unknown action']);
}
