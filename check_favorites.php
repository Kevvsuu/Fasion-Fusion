<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in as a user']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get item IDs from form data
    if (!isset($_POST['item_ids'])) {
        echo json_encode(['success' => false, 'message' => 'No item IDs provided']);
        exit();
    }
    
    $itemIds = json_decode($_POST['item_ids'], true);

    if (empty($itemIds)) {
        echo json_encode(['success' => true, 'favorites' => []]);
        exit();
    }

    try {
        // Create placeholders for the IN clause
        $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
        
        // Check which items are favorited
        $stmt = $pdo->prepare("SELECT item_id FROM favorite_items WHERE user_id = ? AND item_id IN ($placeholders)");
        $params = array_merge([$_SESSION['user_id']], $itemIds);
        $stmt->execute($params);
        
        $favorites = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo json_encode(['success' => true, 'favorites' => $favorites]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error checking favorites: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>