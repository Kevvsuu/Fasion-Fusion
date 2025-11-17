<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

// Handle item deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("DELETE FROM favorite_items WHERE item_id = ?");
        $stmt->execute([$id]);
        
        $stmt = $pdo->prepare("DELETE FROM sales WHERE item_id = ?");
        $stmt->execute([$id]);
        
        $stmt = $pdo->prepare("
            DELETE FROM saved_outfits 
            WHERE (top_item_id = ? AND bottom_item_id IS NULL)
               OR (bottom_item_id = ? AND top_item_id IS NULL)
        ");
        $stmt->execute([$id, $id]);
        
        $stmt = $pdo->prepare("UPDATE saved_outfits SET top_item_id = NULL WHERE top_item_id = ?");
        $stmt->execute([$id]);
        
        $stmt = $pdo->prepare("UPDATE saved_outfits SET bottom_item_id = NULL WHERE bottom_item_id = ?");
        $stmt->execute([$id]);
        
        $stmt = $pdo->prepare("SELECT image_path FROM items WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        
        $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($item && !empty($item['image_path']) && file_exists($item['image_path'])) {
            unlink($item['image_path']);
        }
        
        $pdo->commit();
        
        header('Location: admin.php?message=item_deleted');
        exit();
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        header('Location: admin.php?error=delete_failed');
        exit();
    }
}

// Handle add/edit item
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
    
    if (empty($name) || $price < 0 || $stock < 0) {
        header('Location: admin.php?error=invalid_input');
        exit();
    }
    
    $image_path = $_POST['existing_image'] ?? '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        $imageFileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($imageFileType, $allowedExtensions)) {
            header('Location: admin.php?error=invalid_file_type');
            exit();
        }
        
        if ($_FILES['image']['size'] > 5242880) {
            header('Location: admin.php?error=file_too_large');
            exit();
        }
        
        $imageInfo = getimagesize($_FILES['image']['tmp_name']);
        if ($imageInfo === false) {
            header('Location: admin.php?error=invalid_image');
            exit();
        }
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image_path = $targetPath;
            
            if ($id && !empty($_POST['existing_image']) && file_exists($_POST['existing_image'])) {
                unlink($_POST['existing_image']);
            }
        } else {
            header('Location: admin.php?error=upload_failed');
            exit();
        }
    }
    
    try {
        if ($id) {
            if (empty($image_path)) {
                header('Location: admin.php?error=image_required');
                exit();
            }
            $stmt = $pdo->prepare("UPDATE items SET name=?, category_id=?, price=?, image_path=?, stock=? WHERE id=?");
            $stmt->execute([$name, $category_id, $price, $image_path, $stock, $id]);
            header('Location: admin.php?message=item_updated');
        } else {
            if (empty($image_path)) {
                header('Location: admin.php?error=image_required');
                exit();
            }
            $stmt = $pdo->prepare("INSERT INTO items (name, category_id, price, image_path, stock) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category_id, $price, $image_path, $stock]);
            header('Location: admin.php?message=item_added');
        }
        exit();
    } catch (Exception $e) {
        header('Location: admin.php?error=database_error');
        exit();
    }
}

// Fetch all items
$stmt = $pdo->query("
    SELECT i.*, c.name as category_name, c.gender, c.type 
    FROM items i 
    JOIN categories c ON i.category_id = c.id 
    ORDER BY c.gender, c.type, i.name
");
$items = $stmt->fetchAll();

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY gender, type, name");
$categories = $stmt->fetchAll();

// Get item to edit
$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editItem = $stmt->fetch();
}

// Calculate statistics
$totalItems = count($items);
$inStock = count(array_filter($items, function($item) { return $item['stock'] > 0; }));
$outOfStock = count(array_filter($items, function($item) { return $item['stock'] == 0; }));
$totalValue = array_sum(array_map(function($item) { return $item['price'] * $item['stock']; }, $items));
$lowStockCount = count(array_filter($items, function($item) { return $item['stock'] > 0 && $item['stock'] <= 5; }));

// User engagement statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$totalUsers = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM saved_outfits");
$totalOutfits = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM favorite_items");
$totalFavorites = $stmt->fetch()['total'];

// Most favorited items
$stmt = $pdo->query("
    SELECT i.id, i.name, i.image_path, c.name as category_name, c.gender, COUNT(f.id) as fav_count
    FROM items i
    LEFT JOIN favorite_items f ON i.id = f.item_id
    JOIN categories c ON i.category_id = c.id
    GROUP BY i.id
    ORDER BY fav_count DESC
    LIMIT 10
");
$topFavorites = $stmt->fetchAll();

// Most used in outfits
$stmt = $pdo->query("
    SELECT i.id, i.name, i.image_path, c.name as category_name, c.gender,
           (SELECT COUNT(*) FROM saved_outfits WHERE top_item_id = i.id OR bottom_item_id = i.id) as outfit_count
    FROM items i
    JOIN categories c ON i.category_id = c.id
    HAVING outfit_count > 0
    ORDER BY outfit_count DESC
    LIMIT 10
");
$topOutfitItems = $stmt->fetchAll();

// Category popularity
$stmt = $pdo->query("
    SELECT c.id, c.name, c.gender, c.type, COUNT(f.id) as fav_count
    FROM categories c
    LEFT JOIN items i ON c.id = i.category_id
    LEFT JOIN favorite_items f ON i.id = f.item_id
    GROUP BY c.id
    ORDER BY fav_count DESC
");
$categoryStats = $stmt->fetchAll();

// Stock distribution by category
$stmt = $pdo->query("
    SELECT c.name, c.gender, COUNT(i.id) as item_count, SUM(i.stock) as total_stock
    FROM categories c
    LEFT JOIN items i ON c.id = i.category_id
    GROUP BY c.id
    ORDER BY c.gender, c.name
");
$stockByCategory = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Fashion Fusion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pink-light': '#F3CCDE',
                        'pink-medium': '#D6A8C4',
                        'mauve': '#BA88AE',
                        'purple': '#9E6899',
                        'purple-deep': '#5B3765',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #F3CCDE 0%, #D6A8C4 50%, #BA88AE 100%);
            min-height: 100vh;
        }
        
        .glass-card {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(91, 55, 101, 0.15);
        }
        
        .gradient-header {
            background: linear-gradient(135deg, #5B3765 0%, #9E6899 100%);
        }
        
        .stat-card {
            background: linear-gradient(145deg, #ffffff 0%, #F3CCDE 100%);
            border-left: 4px solid #9E6899;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(91, 55, 101, 0.2);
        }
        
        .btn-purple {
            background: linear-gradient(135deg, #9E6899 0%, #BA88AE 100%);
            transition: all 0.3s ease;
        }
        
        .btn-purple:hover {
            background: linear-gradient(135deg, #BA88AE 0%, #D6A8C4 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(158, 104, 153, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #fbbf24 0%, #fcd34d 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
        }
        
        .search-input:focus {
            border-color: #BA88AE;
            box-shadow: 0 0 0 3px rgba(186, 136, 174, 0.2);
            outline: none;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        .table-row {
            transition: all 0.2s ease;
        }
        
        .table-row:hover {
            background: linear-gradient(90deg, rgba(243, 204, 222, 0.2) 0%, rgba(255, 255, 255, 0) 100%);
            transform: scale(1.01);
        }
        
        .pattern-bg {
            background-image: radial-gradient(circle at 2px 2px, rgba(158, 104, 153, 0.1) 1px, transparent 0);
            background-size: 30px 30px;
        }

        .tab-btn {
            position: relative;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .tab-btn.active {
            color: #9E6899;
            border-bottom-color: #9E6899;
        }

        .tab-content {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .trend-item {
            transition: all 0.3s ease;
        }

        .trend-item:hover {
            transform: translateX(10px);
            background: linear-gradient(90deg, rgba(243, 204, 222, 0.3) 0%, rgba(255, 255, 255, 0) 100%);
        }
    </style>
</head>
<body class="pattern-bg">
    <!-- Navigation -->
    <nav class="gradient-header shadow-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center">
                        <i class="fas fa-crown text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">Admin Dashboard</h1>
                        <p class="text-white/90 text-xs md:text-sm">Fashion Fusion Management</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2 md:space-x-4">
                    <div class="text-white/90 text-xs md:text-sm hidden sm:block">
                        <i class="fas fa-user-circle"></i>
                        <span class="font-semibold"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                    <a href="home.php" class="bg-white/20 hover:bg-white/30 text-white px-3 md:px-5 py-2 md:py-2.5 rounded-lg transition-all duration-300 font-medium text-sm">
                        <i class="fas fa-globe"></i> <span class="hidden md:inline">View Site</span>
                    </a>
                    <a href="logout.php" class="bg-red-500/90 hover:bg-red-500 text-white px-3 md:px-5 py-2 md:py-2.5 rounded-lg transition-all duration-300 font-medium text-sm">
                        <i class="fas fa-sign-out-alt"></i> <span class="hidden md:inline">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Dashboard Statistics -->
        <div class="mb-8">
            <h2 class="text-xl md:text-2xl font-bold text-purple-deep mb-4 flex items-center">
                <i class="fas fa-chart-line mr-3"></i>
                Quick Overview
            </h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div class="stat-card rounded-2xl p-4 md:p-6 animate-slide-in">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 font-medium mb-1 text-sm md:text-base">Total Items</p>
                            <p class="text-2xl md:text-4xl font-bold text-purple"><?php echo $totalItems; ?></p>
                            <p class="text-xs md:text-sm text-gray-500 mt-1 md:mt-2">Catalog products</p>
                        </div>
                        <div class="w-12 h-12 md:w-16 md:h-16 bg-purple/10 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-boxes text-purple text-xl md:text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card rounded-2xl p-4 md:p-6 animate-slide-in" style="animation-delay: 0.1s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 font-medium mb-1 text-sm md:text-base">Users</p>
                            <p class="text-2xl md:text-4xl font-bold text-green-600"><?php echo $totalUsers; ?></p>
                            <p class="text-xs md:text-sm text-gray-500 mt-1 md:mt-2">Registered</p>
                        </div>
                        <div class="w-12 h-12 md:w-16 md:h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-users text-green-600 text-xl md:text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card rounded-2xl p-4 md:p-6 animate-slide-in" style="animation-delay: 0.2s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 font-medium mb-1 text-sm md:text-base">Outfits</p>
                            <p class="text-2xl md:text-4xl font-bold text-blue-600"><?php echo $totalOutfits; ?></p>
                            <p class="text-xs md:text-sm text-gray-500 mt-1 md:mt-2">Saved</p>
                        </div>
                        <div class="w-12 h-12 md:w-16 md:h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-bookmark text-blue-600 text-xl md:text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card rounded-2xl p-4 md:p-6 animate-slide-in" style="animation-delay: 0.3s;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 font-medium mb-1 text-sm md:text-base">Favorites</p>
                            <p class="text-2xl md:text-4xl font-bold text-rose-600"><?php echo $totalFavorites; ?></p>
                            <p class="text-xs md:text-sm text-gray-500 mt-1 md:mt-2">Total likes</p>
                        </div>
                        <div class="w-12 h-12 md:w-16 md:h-16 bg-rose-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-heart text-rose-600 text-xl md:text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content with Tabs -->
        <div class="glass-card rounded-3xl shadow-xl mb-8">
            <!-- Tab Navigation -->
            <div class="bg-white border-b border-gray-200 rounded-t-3xl overflow-x-auto">
                <div class="flex min-w-max">
                    <button class="tab-btn active px-4 md:px-6 py-3 md:py-4 font-semibold text-sm md:text-base whitespace-nowrap" onclick="switchTab(event, 'addItem')">
                        <i class="fas fa-plus-circle mr-2"></i>Add Item
                    </button>
                    <button class="tab-btn px-4 md:px-6 py-3 md:py-4 font-semibold text-gray-600 hover:text-purple text-sm md:text-base whitespace-nowrap" onclick="switchTab(event, 'inventory')">
                        <i class="fas fa-warehouse mr-2"></i>Inventory
                    </button>
                    <button class="tab-btn px-4 md:px-6 py-3 md:py-4 font-semibold text-gray-600 hover:text-purple text-sm md:text-base whitespace-nowrap" onclick="switchTab(event, 'statistics')">
                        <i class="fas fa-chart-bar mr-2"></i>Statistics
                    </button>
                    <button class="tab-btn px-4 md:px-6 py-3 md:py-4 font-semibold text-gray-600 hover:text-purple text-sm md:text-base whitespace-nowrap" onclick="switchTab(event, 'userTrends')">
                        <i class="fas fa-fire mr-2"></i>Trends
                    </button>
                    <button class="tab-btn px-4 md:px-6 py-3 md:py-4 font-semibold text-gray-600 hover:text-purple text-sm md:text-base whitespace-nowrap" onclick="switchTab(event, 'userManagement')">
                        <i class="fas fa-users-cog mr-2"></i>Users
                    </button>
                </div>
            </div>
            
            <!-- Tab Content -->
            <div class="p-4 md:p-6">
                <!-- Add New Item Tab -->
                <div id="addItemTab" class="tab-content">
                    <div class="mb-6">
                        <h3 class="text-xl md:text-2xl font-bold text-purple-deep mb-2">
                            <?php echo $editItem ? 'Edit Product' : 'Add New Product'; ?>
                        </h3>
                        <p class="text-sm md:text-base text-gray-600">Fill in the product details for your catalog</p>
                    </div>

                    <form method="POST" enctype="multipart/form-data" id="itemForm" class="space-y-6">
                        <?php if ($editItem): ?>
                            <input type="hidden" name="id" value="<?php echo $editItem['id']; ?>">
                            <input type="hidden" name="existing_image" value="<?php echo $editItem['image_path']; ?>">
                        <?php endif; ?>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 text-sm md:text-base">
                                    <i class="fas fa-tag text-purple"></i> Product Name *
                                </label>
                                <input type="text" name="name" value="<?php echo $editItem ? htmlspecialchars($editItem['name']) : ''; ?>" 
                                       class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base"
                                       placeholder="e.g., Floral Summer Dress" required>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 text-sm md:text-base">
                                    <i class="fas fa-list text-purple"></i> Category *
                                </label>
                                <select name="category_id" class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                            <?php if ($editItem && $editItem['category_id'] == $category['id']) echo 'selected'; ?>>
                                            <?php echo ucfirst($category['gender']) . ' ' . $category['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 text-sm md:text-base">
                                    <i class="fas fa-peso-sign text-purple"></i> Display Price (₱) *
                                </label>
                                <input type="number" step="0.01" name="price" value="<?php echo $editItem ? $editItem['price'] : ''; ?>" 
                                       class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base"
                                       placeholder="0.00" required>
                                <p class="text-xs md:text-sm text-gray-500 mt-1">For catalog display only</p>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 text-sm md:text-base">
                                    <i class="fas fa-boxes text-purple"></i> Stock Quantity *
                                </label>
                                <input type="number" name="stock" value="<?php echo $editItem ? $editItem['stock'] : '1'; ?>" 
                                       class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base"
                                       min="0" required>
                                <p class="text-xs md:text-sm text-gray-500 mt-1">Available in store</p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2 text-sm md:text-base">
                                <i class="fas fa-image text-purple"></i> Product Image *
                            </label>
                            <input type="file" name="image" id="imageInput"
                                   class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base"
                                   accept="image/*" <?php if (!$editItem) echo 'required'; ?>>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">Upload high-quality image (JPG, PNG, GIF)</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <?php if ($editItem && $editItem['image_path']): ?>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2 text-sm md:text-base">Current Image</label>
                                    <img src="<?php echo $editItem['image_path']; ?>" alt="Current" 
                                         class="w-full max-w-xs h-40 md:h-48 object-cover rounded-xl shadow-lg">
                                </div>
                            <?php endif; ?>
                            
                            <div id="newImagePreview" class="hidden">
                                <label class="block text-gray-700 font-semibold mb-2 text-sm md:text-base">New Image Preview</label>
                                <img src="" alt="Preview" id="imagePreview" 
                                     class="w-full max-w-xs h-40 md:h-48 object-cover rounded-xl shadow-lg">
                            </div>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                            <button type="submit" class="btn-purple text-white px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-base md:text-lg shadow-lg flex items-center justify-center space-x-2">
                                <i class="fas <?php echo $editItem ? 'fa-save' : 'fa-plus'; ?>"></i>
                                <span><?php echo $editItem ? 'Update Product' : 'Add to Catalog'; ?></span>
                            </button>
                            
                            <?php if ($editItem): ?>
                                <a href="admin.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 md:px-8 py-3 md:py-4 rounded-xl font-bold text-base md:text-lg shadow-lg flex items-center justify-center space-x-2 transition-all duration-300">
                                    <i class="fas fa-times"></i>
                                    <span>Cancel</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <!-- Inventory Stocks Tab -->
                <div id="inventoryTab" class="tab-content hidden">
                    <div class="mb-6">
                        <h3 class="text-xl md:text-2xl font-bold text-purple-deep mb-2">Inventory Management</h3>
                        <p class="text-sm md:text-base text-gray-600">Manage your product catalog and stock levels</p>
                    </div>

                    <!-- Search and Filter -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-6">
                        <div class="md:col-span-6">
                            <div class="relative">
                                <input type="text" id="searchInput" 
                                       class="w-full px-4 py-2 md:py-3 pl-10 md:pl-12 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base"
                                       placeholder="Search products...">
                                <i class="fas fa-search absolute left-3 md:left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        
                        <div class="md:col-span-3">
                            <select id="stockFilter" class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base">
                                <option value="all">All Stock Status</option>
                                <option value="in-stock">In Stock</option>
                                <option value="out-of-stock">Out of Stock</option>
                                <option value="low-stock">Low Stock (≤ 5)</option>
                            </select>
                        </div>
                        
                        <div class="md:col-span-3">
                            <select id="categoryFilter" class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base">
                                <option value="all">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo ucfirst($category['gender']) . ' ' . $category['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="overflow-x-auto rounded-2xl shadow-lg">
                        <table class="w-full min-w-max">
                            <thead class="bg-gradient-to-r from-purple to-mauve text-white">
                                <tr>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left font-semibold text-sm md:text-base">Image</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left font-semibold text-sm md:text-base">Product</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left font-semibold text-sm md:text-base">Category</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left font-semibold text-sm md:text-base">Price</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left font-semibold text-sm md:text-base">Stock</th>
                                    <th class="px-4 md:px-6 py-3 md:py-4 text-left font-semibold text-sm md:text-base">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody" class="bg-white divide-y divide-gray-200">
                                <?php foreach ($items as $item): ?>
                                    <tr class="table-row" 
                                        data-name="<?php echo strtolower($item['name']); ?>"
                                        data-category="<?php echo $item['category_id']; ?>"
                                        data-stock="<?php echo $item['stock']; ?>">
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <img src="<?php echo $item['image_path']; ?>" 
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                 class="w-12 h-12 md:w-16 md:h-16 object-cover rounded-lg shadow-md hover:scale-110 transition-transform duration-200 cursor-pointer"
                                                 onclick="showImageModal('<?php echo $item['image_path']; ?>', '<?php echo htmlspecialchars($item['name']); ?>')">
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <div class="font-semibold text-gray-900 text-sm md:text-base"><?php echo htmlspecialchars($item['name']); ?></div>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <span class="bg-pink-light text-purple px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-medium">
                                                <?php echo ucfirst($item['gender']) . ' ' . $item['category_name']; ?>
                                            </span>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <span class="font-bold text-green-600 text-sm md:text-base">₱<?php echo number_format($item['price'], 2); ?></span>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <span class="px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-semibold <?php 
                                                echo $item['stock'] > 5 ? 'bg-green-100 text-green-800' : 
                                                    ($item['stock'] > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
                                            ?>">
                                                <?php echo $item['stock'] > 0 ? $item['stock'] : 'Out'; ?>
                                            </span>
                                        </td>
                                        <td class="px-4 md:px-6 py-3 md:py-4">
                                            <div class="flex space-x-2">
                                                <a href="admin.php?edit=<?php echo $item['id']; ?>" 
                                                   class="btn-warning text-white px-2 md:px-3 py-1.5 md:py-2 rounded-lg text-xs md:text-sm font-medium transition-all duration-200"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <button onclick="deleteItem(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>')"
                                                        class="btn-danger text-white px-2 md:px-3 py-1.5 md:py-2 rounded-lg text-xs md:text-sm font-medium transition-all duration-200"
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div id="noResults" class="hidden text-center py-12">
                        <i class="fas fa-search text-4xl md:text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-600 text-base md:text-lg font-medium">No products found</p>
                        <p class="text-gray-500 text-sm md:text-base mt-2">Try adjusting your search or filters</p>
                    </div>

                    <div class="mt-6 text-xs md:text-sm text-gray-600">
                        Showing <span id="itemCount"><?php echo count($items); ?></span> of <?php echo count($items); ?> products
                    </div>
                </div>
                
                <!-- Statistics Tab -->
                <div id="statisticsTab" class="tab-content hidden">
                    <div class="mb-6">
                        <h3 class="text-xl md:text-2xl font-bold text-purple-deep mb-2">Catalog Statistics</h3>
                        <p class="text-sm md:text-base text-gray-600">Overview of your inventory and product distribution</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6">
                        <!-- Stock Status -->
                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-box-open mr-2"></i>
                                Stock Status Overview
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                                    <span class="font-medium text-gray-700 text-sm md:text-base">In Stock</span>
                                    <span class="text-xl md:text-2xl font-bold text-green-600"><?php echo $inStock; ?></span>
                                </div>
                                <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                                    <span class="font-medium text-gray-700 text-sm md:text-base">Low Stock (≤5)</span>
                                    <span class="text-xl md:text-2xl font-bold text-yellow-600"><?php echo $lowStockCount; ?></span>
                                </div>
                                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                                    <span class="font-medium text-gray-700 text-sm md:text-base">Out of Stock</span>
                                    <span class="text-xl md:text-2xl font-bold text-red-600"><?php echo $outOfStock; ?></span>
                                </div>
                            </div>
                            <div class="mt-6">
                                <canvas id="stockChart"></canvas>
                            </div>
                        </div>

                        <!-- Category Distribution -->
                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-layer-group mr-2"></i>
                                Stock by Category
                            </h4>
                            <div class="space-y-2 mb-6 max-h-96 overflow-y-auto">
                                <?php foreach ($stockByCategory as $cat): ?>
                                    <div class="p-3 bg-gradient-to-r from-pink-light/30 to-transparent rounded-lg">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="font-medium text-gray-700 text-sm md:text-base">
                                                <?php echo ucfirst($cat['gender']) . ' ' . $cat['name']; ?>
                                            </span>
                                            <span class="font-bold text-purple text-sm md:text-base"><?php echo $cat['total_stock']; ?></span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-gradient-to-r from-purple to-mauve h-2 rounded-full" 
                                                 style="width: <?php echo $totalItems > 0 ? ($cat['item_count'] / $totalItems * 100) : 0; ?>%"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Stats -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-chart-pie mr-2"></i>
                                Gender Distribution
                            </h4>
                            <canvas id="genderChart"></canvas>
                        </div>

                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-chart-line mr-2"></i>
                                Price Range Analysis
                            </h4>
                            <div class="space-y-3">
                                <?php
                                $priceRanges = [
                                    ['min' => 0, 'max' => 500, 'label' => '₱0 - ₱500'],
                                    ['min' => 500, 'max' => 1000, 'label' => '₱500 - ₱1,000'],
                                    ['min' => 1000, 'max' => 2000, 'label' => '₱1,000 - ₱2,000'],
                                    ['min' => 2000, 'max' => 999999, 'label' => '₱2,000+']
                                ];
                                foreach ($priceRanges as $range):
                                    $count = count(array_filter($items, function($item) use ($range) {
                                        return $item['price'] >= $range['min'] && $item['price'] < $range['max'];
                                    }));
                                ?>
                                    <div class="flex justify-between items-center p-3 bg-gradient-to-r from-mauve/20 to-transparent rounded-lg">
                                        <span class="font-medium text-gray-700 text-sm md:text-base"><?php echo $range['label']; ?></span>
                                        <span class="text-lg md:text-xl font-bold text-purple"><?php echo $count; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- User Trends Tab -->
                <div id="userTrendsTab" class="tab-content hidden">
                    <div class="mb-6">
                        <h3 class="text-xl md:text-2xl font-bold text-purple-deep mb-2">User Trends & Popularity</h3>
                        <p class="text-sm md:text-base text-gray-600">See what your customers love most</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6">
                        <!-- Most Favorited Items -->
                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-heart text-rose-500 mr-2"></i>
                                Most Favorited Products
                            </h4>
                            <div class="space-y-3 max-h-96 overflow-y-auto">
                                <?php foreach (array_slice($topFavorites, 0, 10) as $idx => $fav): ?>
                                    <div class="trend-item flex items-center space-x-3 md:space-x-4 p-3 rounded-lg border border-gray-200">
                                        <div class="flex-shrink-0 w-6 h-6 md:w-8 md:h-8 bg-gradient-to-br from-rose-400 to-rose-600 rounded-full flex items-center justify-center text-white font-bold text-xs md:text-sm">
                                            <?php echo $idx + 1; ?>
                                        </div>
                                        <img src="<?php echo $fav['image_path']; ?>" alt="" class="w-10 h-10 md:w-12 md:h-12 object-cover rounded-lg flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <div class="font-semibold text-gray-900 text-sm md:text-base truncate"><?php echo htmlspecialchars($fav['name']); ?></div>
                                            <div class="text-xs md:text-sm text-gray-500"><?php echo ucfirst($fav['gender']) . ' ' . $fav['category_name']; ?></div>
                                        </div>
                                        <div class="text-right flex-shrink-0">
                                            <div class="text-lg md:text-2xl font-bold text-rose-600"><?php echo $fav['fav_count']; ?></div>
                                            <div class="text-xs text-gray-500 hidden md:block">favorites</div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Most Used in Outfits -->
                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-bookmark text-blue-500 mr-2"></i>
                                Most Used in Outfits
                            </h4>
                            <div class="space-y-3 max-h-96 overflow-y-auto">
                                <?php foreach (array_slice($topOutfitItems, 0, 10) as $idx => $outfit): ?>
                                    <div class="trend-item flex items-center space-x-3 md:space-x-4 p-3 rounded-lg border border-gray-200">
                                        <div class="flex-shrink-0 w-6 h-6 md:w-8 md:h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs md:text-sm">
                                            <?php echo $idx + 1; ?>
                                        </div>
                                        <img src="<?php echo $outfit['image_path']; ?>" alt="" class="w-10 h-10 md:w-12 md:h-12 object-cover rounded-lg flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <div class="font-semibold text-gray-900 text-sm md:text-base truncate"><?php echo htmlspecialchars($outfit['name']); ?></div>
                                            <div class="text-xs md:text-sm text-gray-500"><?php echo ucfirst($outfit['gender']) . ' ' . $outfit['category_name']; ?></div>
                                        </div>
                                        <div class="text-right flex-shrink-0">
                                            <div class="text-lg md:text-2xl font-bold text-blue-600"><?php echo $outfit['outfit_count']; ?></div>
                                            <div class="text-xs text-gray-500 hidden md:block">outfits</div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Category Popularity Chart -->
                    <div class="glass-card rounded-2xl p-4 md:p-6 mb-6">
                        <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                            <i class="fas fa-chart-bar mr-2"></i>
                            Category Popularity by Favorites
                        </h4>
                        <canvas id="categoryPopularityChart"></canvas>
                    </div>

                    <!-- User Engagement Metrics -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                        <div class="glass-card rounded-2xl p-4 md:p-6 text-center">
                            <div class="w-12 h-12 md:w-16 md:h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-check text-green-600 text-xl md:text-2xl"></i>
                            </div>
                            <div class="text-2xl md:text-3xl font-bold text-green-600 mb-2"><?php echo $totalUsers; ?></div>
                            <div class="text-gray-600 font-medium text-sm md:text-base">Active Users</div>
                            <div class="text-xs md:text-sm text-gray-500 mt-2">Registered customers</div>
                        </div>

                        <div class="glass-card rounded-2xl p-4 md:p-6 text-center">
                            <div class="w-12 h-12 md:w-16 md:h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-bookmark text-blue-600 text-xl md:text-2xl"></i>
                            </div>
                            <div class="text-2xl md:text-3xl font-bold text-blue-600 mb-2"><?php echo $totalOutfits; ?></div>
                            <div class="text-gray-600 font-medium text-sm md:text-base">Saved Outfits</div>
                            <div class="text-xs md:text-sm text-gray-500 mt-2">User combinations</div>
                        </div>

                        <div class="glass-card rounded-2xl p-4 md:p-6 text-center">
                            <div class="w-12 h-12 md:w-16 md:h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-heart text-rose-600 text-xl md:text-2xl"></i>
                            </div>
                            <div class="text-2xl md:text-3xl font-bold text-rose-600 mb-2"><?php echo $totalFavorites; ?></div>
                            <div class="text-gray-600 font-medium text-sm md:text-base">Total Favorites</div>
                            <div class="text-xs md:text-sm text-gray-500 mt-2">Avg: <?php echo $totalItems > 0 ? round($totalFavorites / $totalItems, 1) : 0; ?> per item</div>
                        </div>
                    </div>
                </div>

                <!-- User Management Tab -->
                <div id="userManagementTab" class="tab-content hidden">
                    <div class="mb-6">
                        <h3 class="text-xl md:text-2xl font-bold text-purple-deep mb-2">User Management</h3>
                        <p class="text-sm md:text-base text-gray-600">Manage registered users and monitor their activity</p>
                    </div>

                    <!-- User Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-6">
                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 font-medium mb-1 text-sm md:text-base">Total Users</p>
                                    <p class="text-2xl md:text-4xl font-bold text-purple" id="userStatsTotal">0</p>
                                </div>
                                <div class="w-12 h-12 md:w-16 md:h-16 bg-purple/10 rounded-2xl flex items-center justify-center">
                                    <i class="fas fa-users text-purple text-xl md:text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 font-medium mb-1 text-sm md:text-base">Active</p>
                                    <p class="text-2xl md:text-4xl font-bold text-green-600" id="userStatsActive">0</p>
                                </div>
                                <div class="w-12 h-12 md:w-16 md:h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                                    <i class="fas fa-user-check text-green-600 text-xl md:text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 font-medium mb-1 text-sm md:text-base">Inactive</p>
                                    <p class="text-2xl md:text-4xl font-bold text-gray-600" id="userStatsInactive">0</p>
                                </div>
                                <div class="w-12 h-12 md:w-16 md:h-16 bg-gray-100 rounded-2xl flex items-center justify-center">
                                    <i class="fas fa-user-slash text-gray-600 text-xl md:text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Filter -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="relative">
                            <input type="text" id="userSearchInput" 
                                class="w-full px-4 py-2 md:py-3 pl-10 md:pl-12 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base"
                                placeholder="Search users...">
                            <i class="fas fa-search absolute left-3 md:left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        
                        <select id="userActivityFilter" class="w-full px-3 md:px-4 py-2 md:py-3 border-2 border-gray-200 rounded-xl search-input text-sm md:text-base">
                            <option value="all">All Users</option>
                            <option value="active">Active Users</option>
                            <option value="inactive">Inactive Users</option>
                            <option value="high-engagement">High Engagement (5+)</option>
                        </select>
                    </div>

                    <!-- User Activity Chart -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6">
                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-chart-line mr-2"></i>
                                User Engagement
                            </h4>
                            <canvas id="userEngagementChart"></canvas>
                        </div>

                        <div class="glass-card rounded-2xl p-4 md:p-6">
                            <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4 flex items-center">
                                <i class="fas fa-star mr-2"></i>
                                Top Active Users
                            </h4>
                            <div id="topActiveUsers" class="space-y-3 max-h-80 overflow-y-auto">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="glass-card rounded-2xl p-4 md:p-6">
                        <h4 class="text-base md:text-lg font-bold text-purple-deep mb-4">All Users</h4>
                        <div class="overflow-x-auto rounded-xl">
                            <table class="w-full min-w-max">
                                <thead class="bg-gradient-to-r from-purple to-mauve text-white">
                                    <tr>
                                        <th class="px-3 md:px-6 py-3 md:py-4 text-left font-semibold text-xs md:text-sm">ID</th>
                                        <th class="px-3 md:px-6 py-3 md:py-4 text-left font-semibold text-xs md:text-sm">Username</th>
                                        <th class="px-3 md:px-6 py-3 md:py-4 text-left font-semibold text-xs md:text-sm hidden lg:table-cell">Full Name</th>
                                        <th class="px-3 md:px-6 py-3 md:py-4 text-left font-semibold text-xs md:text-sm hidden md:table-cell">Email</th>
                                        <th class="px-3 md:px-6 py-3 md:py-4 text-left font-semibold text-xs md:text-sm">Favorites</th>
                                        <th class="px-3 md:px-6 py-3 md:py-4 text-left font-semibold text-xs md:text-sm">Outfits</th>
                                        <th class="px-3 md:px-6 py-3 md:py-4 text-left font-semibold text-xs md:text-sm">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div id="noUserResults" class="hidden text-center py-12">
                            <i class="fas fa-user-slash text-4xl md:text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-600 text-base md:text-lg font-medium">No users found</p>
                            <p class="text-gray-500 text-sm md:text-base mt-2">Try adjusting your search or filters</p>
                        </div>

                        <div class="mt-6 text-xs md:text-sm text-gray-600">
                            Showing <span id="userCount">0</span> users
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4" onclick="closeImageModal()">
        <div class="max-w-4xl w-full" onclick="event.stopPropagation()">
            <div class="glass-card rounded-2xl shadow-2xl overflow-hidden">
                <div class="gradient-header text-white p-4 flex justify-between items-center">
                    <h3 id="modalTitle" class="text-lg md:text-xl font-bold truncate"></h3>
                    <button onclick="closeImageModal()" class="text-white hover:text-gray-200 text-2xl ml-4">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4 md:p-6 bg-white">
                    <img id="modalImage" src="" alt="" class="w-full h-auto max-h-96 object-contain rounded-lg">
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4" onclick="closeConfirmModal()">
        <div class="glass-card rounded-2xl shadow-2xl max-w-md w-full" onclick="event.stopPropagation()">
            <div class="p-4 md:p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i id="confirmIcon" class="fas fa-exclamation-triangle text-red-600 text-lg md:text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 id="confirmTitle" class="text-lg md:text-xl font-bold text-gray-900">Confirm Action</h3>
                        <p id="confirmMessage" class="text-sm md:text-base text-gray-600 mt-1">Are you sure?</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 pt-4">
                    <button id="confirmButton" 
                            class="flex-1 btn-danger text-white py-2 md:py-3 rounded-xl font-semibold transition-all duration-200 text-sm md:text-base">
                        Confirm
                    </button>
                    <button onclick="closeConfirmModal()" 
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 md:py-3 rounded-xl font-semibold transition-all duration-200 text-sm md:text-base">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let allUsers = [];
        let userEngagementChart = null;
        let stockChart = null;
        let genderChart = null;
        let categoryPopularityChart = null;

        // Image preview
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const previewContainer = document.getElementById('newImagePreview');
            
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(this.files[0]);
            } else {
                previewContainer.classList.add('hidden');
            }
        });

        // Tab switching functionality
        function switchTab(event, tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab and mark button as active
            document.getElementById(tabName + 'Tab').classList.remove('hidden');
            event.currentTarget.classList.add('active');

            // Initialize charts or load data when tabs are opened
            if (tabName === 'statistics') {
                setTimeout(initStatisticsCharts, 100);
            } else if (tabName === 'userTrends') {
                setTimeout(initUserTrendsCharts, 100);
            } else if (tabName === 'userManagement') {
                setTimeout(loadUsers, 100);
            }
        }

        // Search and Filter functionality for items
        const searchInput = document.getElementById('searchInput');
        const stockFilter = document.getElementById('stockFilter');
        const categoryFilter = document.getElementById('categoryFilter');
        const itemsTable = document.getElementById('itemsTableBody');
        const noResults = document.getElementById('noResults');
        const itemCount = document.getElementById('itemCount');

        function filterItems() {
            const searchTerm = searchInput.value.toLowerCase();
            const stockValue = stockFilter.value;
            const categoryValue = categoryFilter.value;
            const rows = itemsTable.querySelectorAll('tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.dataset.name;
                const category = row.dataset.category;
                const stock = parseInt(row.dataset.stock);

                let showRow = true;

                if (searchTerm && !name.includes(searchTerm)) {
                    showRow = false;
                }

                if (stockValue !== 'all') {
                    if (stockValue === 'in-stock' && stock === 0) showRow = false;
                    if (stockValue === 'out-of-stock' && stock > 0) showRow = false;
                    if (stockValue === 'low-stock' && (stock === 0 || stock > 5)) showRow = false;
                }

                if (categoryValue !== 'all' && category !== categoryValue) {
                    showRow = false;
                }

                row.style.display = showRow ? '' : 'none';
                if (showRow) visibleCount++;
            });

            itemCount.textContent = visibleCount;

            if (visibleCount === 0) {
                itemsTable.parentElement.parentElement.style.display = 'none';
                noResults.classList.remove('hidden');
            } else {
                itemsTable.parentElement.parentElement.style.display = '';
                noResults.classList.add('hidden');
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterItems);
        if (stockFilter) stockFilter.addEventListener('change', filterItems);
        if (categoryFilter) categoryFilter.addEventListener('change', filterItems);

        // Modal functions
        function showImageModal(imageSrc, itemName) {
            const modal = document.getElementById('imageModal');
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalTitle').textContent = itemName;
            modal.classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }

        function showConfirmModal(title, message, onConfirm, iconClass = 'fa-exclamation-triangle') {
            const modal = document.getElementById('confirmModal');
            document.getElementById('confirmTitle').textContent = title;
            document.getElementById('confirmMessage').textContent = message;
            document.getElementById('confirmIcon').className = `fas ${iconClass} text-red-600 text-lg md:text-xl`;
            
            const confirmBtn = document.getElementById('confirmButton');
            const newConfirmBtn = confirmBtn.cloneNode(true);
            confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
            
            newConfirmBtn.addEventListener('click', function() {
                closeConfirmModal();
                onConfirm();
            });
            
            modal.classList.remove('hidden');
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.add('hidden');
        }

        function deleteItem(itemId, itemName) {
            showConfirmModal(
                'Delete Product',
                `Are you sure you want to delete "${itemName}"? This action cannot be undone.`,
                function() {
                    window.location.href = `admin.php?delete=${itemId}`;
                },
                'fa-trash'
            );
        }

        // Initialize Statistics Charts
        function initStatisticsCharts() {
            // Stock Status Chart
            const stockCtx = document.getElementById('stockChart');
            if (stockCtx) {
                if (stockChart) {
                    stockChart.destroy();
                }
                stockChart = new Chart(stockCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                        datasets: [{
                            data: [<?php echo $inStock; ?>, <?php echo $lowStockCount; ?>, <?php echo $outOfStock; ?>],
                            backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 10,
                                    font: {
                                        size: window.innerWidth < 768 ? 10 : 12
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Gender Distribution Chart
            const genderCtx = document.getElementById('genderChart');
            if (genderCtx) {
                if (genderChart) {
                    genderChart.destroy();
                }
                const maleItems = <?php echo count(array_filter($items, function($i) { return $i['gender'] === 'male'; })); ?>;
                const femaleItems = <?php echo count(array_filter($items, function($i) { return $i['gender'] === 'female'; })); ?>;
                
                genderChart = new Chart(genderCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Female', 'Male'],
                        datasets: [{
                            data: [femaleItems, maleItems],
                            backgroundColor: ['#F3CCDE', '#9E6899'],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 10,
                                    font: {
                                        size: window.innerWidth < 768 ? 10 : 12
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        // Initialize User Trends Charts
        function initUserTrendsCharts() {
            const categoryCtx = document.getElementById('categoryPopularityChart');
            if (categoryCtx) {
                if (categoryPopularityChart) {
                    categoryPopularityChart.destroy();
                }
                const categories = <?php echo json_encode(array_map(function($c) { 
                    return ucfirst($c['gender']) . ' ' . $c['name']; 
                }, $categoryStats)); ?>;
                const favCounts = <?php echo json_encode(array_map(function($c) { 
                    return $c['fav_count']; 
                }, $categoryStats)); ?>;
                
                categoryPopularityChart = new Chart(categoryCtx, {
                    type: 'bar',
                    data: {
                        labels: categories,
                        datasets: [{
                            label: 'Total Favorites',
                            data: favCounts,
                            backgroundColor: 'rgba(158, 104, 153, 0.8)',
                            borderColor: 'rgba(158, 104, 153, 1)',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    font: {
                                        size: window.innerWidth < 768 ? 10 : 12
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: window.innerWidth < 768 ? 9 : 11
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        }

        // Load users when tab is opened
        function loadUsers() {
            fetch('get_users.php')
                .then(response => response.json())
                .then(data => {
                    allUsers = data.users;
                    
                    // Update statistics
                    document.getElementById('userStatsTotal').textContent = data.stats.total;
                    document.getElementById('userStatsActive').textContent = data.stats.active;
                    document.getElementById('userStatsInactive').textContent = data.stats.inactive;
                    
                    // Populate table
                    displayUsers(allUsers);
                    
                    // Show top active users
                    displayTopActiveUsers(data.mostActive);
                    
                    // Initialize chart
                    initUserEngagementChart(data.users);
                })
                .catch(error => {
                    console.error('Error loading users:', error);
                    document.getElementById('usersTableBody').innerHTML = '<tr><td colspan="8" class="px-6 py-4 text-center text-red-600">Error loading users. Please refresh the page.</td></tr>';
                });
        }

        // Display users in table
        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');
            const noResults = document.getElementById('noUserResults');
            const userCount = document.getElementById('userCount');
            
            if (users.length === 0) {
                tbody.parentElement.parentElement.style.display = 'none';
                noResults.classList.remove('hidden');
                userCount.textContent = '0';
                return;
            }
            
            tbody.parentElement.parentElement.style.display = '';
            noResults.classList.add('hidden');
            userCount.textContent = users.length;
            
            tbody.innerHTML = users.map(user => {
                const totalActivity = parseInt(user.favorite_count) + parseInt(user.outfit_count);
                const isActive = totalActivity > 0;
                
                return `
                    <tr class="table-row" 
                        data-username="${user.username.toLowerCase()}"
                        data-fullname="${user.full_name.toLowerCase()}"
                        data-email="${user.email.toLowerCase()}"
                        data-activity="${totalActivity}">
                        <td class="px-3 md:px-6 py-3 md:py-4 font-semibold text-gray-700 text-sm">#${user.id}</td>
                        <td class="px-3 md:px-6 py-3 md:py-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-6 h-6 md:w-8 md:h-8 bg-gradient-to-br from-purple to-mauve rounded-full flex items-center justify-center text-white font-bold text-xs">
                                    ${user.username.charAt(0).toUpperCase()}
                                </div>
                                <span class="font-semibold text-gray-900 text-sm md:text-base">${user.username}</span>
                            </div>
                        </td>
                        <td class="px-3 md:px-6 py-3 md:py-4 text-gray-700 text-sm hidden lg:table-cell">${user.full_name}</td>
                        <td class="px-3 md:px-6 py-3 md:py-4 text-gray-600 text-xs md:text-sm hidden md:table-cell">${user.email}</td>
                        <td class="px-3 md:px-6 py-3 md:py-4">
                            <span class="bg-rose-100 text-rose-800 px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-semibold">
                                <i class="fas fa-heart"></i> ${user.favorite_count}
                            </span>
                        </td>
                        <td class="px-3 md:px-6 py-3 md:py-4">
                            <span class="bg-blue-100 text-blue-800 px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-semibold">
                                <i class="fas fa-bookmark"></i> ${user.outfit_count}
                            </span>
                        </td>
                        <td class="px-3 md:px-6 py-3 md:py-4">
                            <span class="px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-semibold ${
                                isActive ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                            }">
                                ${isActive ? 'Active' : 'Inactive'}
                            </span>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Display top active users
        function displayTopActiveUsers(users) {
            const container = document.getElementById('topActiveUsers');
            
            if (users.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4 text-sm">No active users yet</p>';
                return;
            }
            
            container.innerHTML = users.slice(0, 5).map((user, idx) => {
                const totalActivity = parseInt(user.favorite_count) + parseInt(user.outfit_count);
                return `
                    <div class="trend-item flex items-center space-x-3 md:space-x-4 p-3 rounded-lg border border-gray-200">
                        <div class="flex-shrink-0 w-6 h-6 md:w-8 md:h-8 bg-gradient-to-br from-purple to-mauve rounded-full flex items-center justify-center text-white font-bold text-xs md:text-sm">
                            ${idx + 1}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold text-gray-900 text-sm md:text-base truncate">${user.username}</div>
                            <div class="text-xs md:text-sm text-gray-500 truncate">${user.full_name}</div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="text-lg md:text-2xl font-bold text-purple">${totalActivity}</div>
                            <div class="text-xs text-gray-500 hidden md:block">activities</div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Initialize user engagement chart
        function initUserEngagementChart(users) {
            const ctx = document.getElementById('userEngagementChart');
            if (!ctx) return;
            
            // Destroy existing chart
            if (userEngagementChart) {
                userEngagementChart.destroy();
            }
            
            // Calculate engagement levels
            const noActivity = users.filter(u => parseInt(u.favorite_count) + parseInt(u.outfit_count) === 0).length;
            const lowActivity = users.filter(u => {
                const total = parseInt(u.favorite_count) + parseInt(u.outfit_count);
                return total > 0 && total <= 5;
            }).length;
            const mediumActivity = users.filter(u => {
                const total = parseInt(u.favorite_count) + parseInt(u.outfit_count);
                return total > 5 && total <= 15;
            }).length;
            const highActivity = users.filter(u => {
                const total = parseInt(u.favorite_count) + parseInt(u.outfit_count);
                return total > 15;
            }).length;
            
            userEngagementChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['No Activity', 'Low (1-5)', 'Medium (6-15)', 'High (15+)'],
                    datasets: [{
                        data: [noActivity, lowActivity, mediumActivity, highActivity],
                        backgroundColor: ['#d1d5db', '#fbbf24', '#9E6899', '#10b981'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 10,
                                font: {
                                    size: window.innerWidth < 768 ? 10 : 12
                                }
                            }
                        }
                    }
                }
            });
        }

        // Filter users
        function filterUsers() {
            const searchTerm = document.getElementById('userSearchInput').value.toLowerCase();
            const activityFilter = document.getElementById('userActivityFilter').value;
            
            let filtered = allUsers.filter(user => {
                const matchesSearch = 
                    user.username.toLowerCase().includes(searchTerm) ||
                    user.full_name.toLowerCase().includes(searchTerm) ||
                    user.email.toLowerCase().includes(searchTerm);
                
                if (!matchesSearch) return false;
                
                const totalActivity = parseInt(user.favorite_count) + parseInt(user.outfit_count);
                
                switch(activityFilter) {
                    case 'active':
                        return totalActivity > 0;
                    case 'inactive':
                        return totalActivity === 0;
                    case 'high-engagement':
                        return totalActivity >= 5;
                    default:
                        return true;
                }
            });
            
            displayUsers(filtered);
        }

        // Add event listeners for user management
        document.addEventListener('DOMContentLoaded', function() {
            const userSearchInput = document.getElementById('userSearchInput');
            const userActivityFilter = document.getElementById('userActivityFilter');
            
            if (userSearchInput) {
                userSearchInput.addEventListener('input', filterUsers);
            }
            
            if (userActivityFilter) {
                userActivityFilter.addEventListener('change', filterUsers);
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
                closeConfirmModal();
            }
        });

        // Handle responsive chart resizing
        window.addEventListener('resize', function() {
            if (stockChart) stockChart.resize();
            if (genderChart) genderChart.resize();
            if (categoryPopularityChart) categoryPopularityChart.resize();
            if (userEngagementChart) userEngagementChart.resize();
        });
    </script>
</body>
</html>