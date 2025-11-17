<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in as a user to save outfits']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId = $_SESSION['user_id'];
    $topItemId = !empty($_POST['top_item_id']) ? (int)$_POST['top_item_id'] : null;
    $bottomItemId = !empty($_POST['bottom_item_id']) ? (int)$_POST['bottom_item_id'] : null;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';

    // Validate that at least one item is selected
    if (!$topItemId && !$bottomItemId) {
        echo json_encode(['success' => false, 'message' => 'Please select at least one item']);
        exit();
    }

    // Validate outfit name
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Please provide a name for your outfit']);
        exit();
    }

    // Check if items exist and belong to the correct user's gender preference
    // (Optional: Add additional validation if needed)

    try {
        $stmt = $pdo->prepare("
            INSERT INTO saved_outfits (user_id, top_item_id, bottom_item_id, name) 
            VALUES (?, ?, ?, ?)
        ");
        $success = $stmt->execute([$userId, $topItemId, $bottomItemId, $name]);
        
        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Outfit saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error saving outfit']);
        }
    } catch (PDOException $e) {
        // Check if it's a duplicate entry error
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            echo json_encode(['success' => false, 'message' => 'An outfit with this name already exists']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error saving outfit: ' . $e->getMessage()]);
        }
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>