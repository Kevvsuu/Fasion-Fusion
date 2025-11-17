<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Fetch all users with their activity stats
$stmt = $pdo->query("
    SELECT u.*,
           (SELECT COUNT(*) FROM favorite_items WHERE user_id = u.id) as favorite_count,
           (SELECT COUNT(*) FROM saved_outfits WHERE user_id = u.id) as outfit_count,
           (SELECT MAX(created_at) FROM saved_outfits WHERE user_id = u.id) as last_activity
    FROM users u
    WHERE u.role = 'user'
    ORDER BY u.id DESC
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate user statistics
$totalUsers = count($users);
$activeUsers = count(array_filter($users, function($u) { 
    return $u['outfit_count'] > 0 || $u['favorite_count'] > 0; 
}));
$inactiveUsers = $totalUsers - $activeUsers;

// User registration trend (last 7 days)
$stmt = $pdo->query("
    SELECT DATE(NOW()) as date, COUNT(*) as count FROM users WHERE role = 'user' AND id > 0
    UNION ALL
    SELECT DATE(NOW() - INTERVAL 1 DAY), 0
    UNION ALL
    SELECT DATE(NOW() - INTERVAL 2 DAY), 0
    UNION ALL
    SELECT DATE(NOW() - INTERVAL 3 DAY), 0
    UNION ALL
    SELECT DATE(NOW() - INTERVAL 4 DAY), 0
    UNION ALL
    SELECT DATE(NOW() - INTERVAL 5 DAY), 0
    UNION ALL
    SELECT DATE(NOW() - INTERVAL 6 DAY), 0
    ORDER BY date DESC
    LIMIT 7
");
$registrationTrend = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Most active users
$mostActiveUsers = array_slice($users, 0, 10);
usort($mostActiveUsers, function($a, $b) {
    $scoreA = ($a['favorite_count'] * 1) + ($a['outfit_count'] * 2);
    $scoreB = ($b['favorite_count'] * 1) + ($b['outfit_count'] * 2);
    return $scoreB - $scoreA;
});

// Output JSON
header('Content-Type: application/json');
echo json_encode([
    'users' => $users,
    'stats' => [
        'total' => $totalUsers,
        'active' => $activeUsers,
        'inactive' => $inactiveUsers
    ],
    'registrationTrend' => $registrationTrend,
    'mostActive' => array_slice($mostActiveUsers, 0, 10)
]);