<?php
require_once 'auth.php';
require_once 'connexion.php';

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

// Clé localStorage pour le panier invité
$cart_key = $is_logged_in ? 'isb_cart_' . $user_id : 'isb_cart_guest';

if ($action === 'add') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $qty = intval($_POST['qty'] ?? 1);

    if (!$product_id) {
        echo json_encode(['success' => false, 'message' => 'Produit invalide']);
        exit;
    }

    // Vérifier que le produit existe
    $result = mysqli_query($conn, "SELECT id, nom, prix FROM produits WHERE id = $product_id");
    $produit = mysqli_fetch_assoc($result);

    if (!$produit) {
        echo json_encode(['success' => false, 'message' => 'Produit introuvable']);
        exit;
    }

    // Récupérer le panier actuel depuis la session
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = [
            'id'    => $product_id,
            'qty'   => $qty,
            'name'  => $produit['nom'],
            'price' => floatval($produit['prix'])
        ];
    }

    $total_items = array_sum(array_column($_SESSION['cart'], 'qty'));
    echo json_encode([
        'success' => true,
        'message' => $produit['nom'] . ' ajouté au panier',
        'cart_count' => $total_items,
        'items' => $_SESSION['cart']
    ]);
    exit;
}

if ($action === 'get') {
    $items = $_SESSION['cart'] ?? [];
    $total_items = array_sum(array_column($items, 'qty'));
    echo json_encode([
        'success' => true,
        'items' => $items,
        'cart_count' => $total_items
    ]);
    exit;
}

if ($action === 'remove') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $_SESSION['cart'] = array_filter($_SESSION['cart'] ?? [], fn($i) => $i['id'] != $product_id);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    echo json_encode(['success' => true, 'items' => $_SESSION['cart']]);
    exit;
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue']);