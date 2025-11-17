<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// Only allow admins to mark items as sold
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo 'Access denied';
    exit();
}

// Get the items from POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (isset($data['items']) && is_array($data['items'])) {
    foreach ($data['items'] as $itemId) {
        // Reduce stock by 1 for each item
        $stmt = $pdo->prepare("UPDATE items SET stock = GREATEST(0, stock - 1) WHERE id = ?");
        $stmt->execute([$itemId]);
        
        // Record the sale
        $stmt = $pdo->prepare("INSERT INTO sales (item_id) VALUES (?)");
        $stmt->execute([$itemId]);
    }
    
    echo 'success';
} else {
    http_response_code(400);
    echo 'Invalid request';
}
?>