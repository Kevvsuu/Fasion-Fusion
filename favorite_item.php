<?php
session_start();
require_once 'config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in as a user to favorite items']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId = $_SESSION['user_id'];
    
    // Get item ID from form data
    if (!isset($_POST['item_id'])) {
        echo json_encode(['success' => false, 'message' => 'No item ID provided']);
        exit();
    }
    
    $itemId = (int)$_POST['item_id'];

    if (!$itemId) {
        echo json_encode(['success' => false, 'message' => 'Invalid item']);
        exit();
    }

    try {
        // Check if item exists
        $stmt = $pdo->prepare("SELECT id FROM items WHERE id = ?");
        $stmt->execute([$itemId]);
        
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Item does not exist']);
            exit();
        }
        
        // Check if already favorited
        $stmt = $pdo->prepare("SELECT id FROM favorite_items WHERE user_id = ? AND item_id = ?");
        $stmt->execute([$userId, $itemId]);
        
        if ($stmt->fetch()) {
            // Already favorited, so remove it
            $stmt = $pdo->prepare("DELETE FROM favorite_items WHERE user_id = ? AND item_id = ?");
            $success = $stmt->execute([$userId, $itemId]);
            
            if ($success) {
                echo json_encode(['success' => true, 'favorited' => false, 'message' => 'Item removed from favorites']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error removing favorite']);
            }
        } else {
            // Add to favorites
            $stmt = $pdo->prepare("INSERT INTO favorite_items (user_id, item_id) VALUES (?, ?)");
            $success = $stmt->execute([$userId, $itemId]);
            
            if ($success) {
                echo json_encode(['success' => true, 'favorited' => true, 'message' => 'Item added to favorites']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error adding favorite']);
            }
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error updating favorites: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>