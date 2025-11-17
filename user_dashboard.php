<?php
session_start();
require_once 'config.php';

// Check if user is logged in as a regular user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: user_login.php');
    exit();
}

// Handle unfavorite action
if (isset($_GET['unfavorite']) && is_numeric($_GET['unfavorite'])) {
    $itemId = (int)$_GET['unfavorite'];
    $stmt = $pdo->prepare("DELETE FROM favorite_items WHERE user_id = ? AND item_id = ?");
    $stmt->execute([$_SESSION['user_id'], $itemId]);
    header('Location: user_dashboard.php?message=item_removed');
    exit();
}

// Handle remove outfit action
if (isset($_GET['remove_outfit']) && is_numeric($_GET['remove_outfit'])) {
    $outfitId = (int)$_GET['remove_outfit'];
    $stmt = $pdo->prepare("DELETE FROM saved_outfits WHERE id = ? AND user_id = ?");
    $stmt->execute([$outfitId, $_SESSION['user_id']]);
    header('Location: user_dashboard.php?message=outfit_removed');
    exit();
}

// Track deleted items BEFORE cleanup
$stmt = $pdo->prepare("
    SELECT so.id, so.top_item_id, so.bottom_item_id,
           top.id as top_exists, bottom.id as bottom_exists
    FROM saved_outfits so
    LEFT JOIN items top ON so.top_item_id = top.id
    LEFT JOIN items bottom ON so.bottom_item_id = bottom.id
    WHERE so.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$outfitsBeforeCleanup = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count deleted items BEFORE auto-cleanup
$deletedItemsBeforeCleanup = 0;
$outfitsWithDeletedItems = 0;

foreach ($outfitsBeforeCleanup as $outfit) {
    $topDeleted = !is_null($outfit['top_item_id']) && is_null($outfit['top_exists']);
    $bottomDeleted = !is_null($outfit['bottom_item_id']) && is_null($outfit['bottom_exists']);
    
    if ($topDeleted || $bottomDeleted) {
        $outfitsWithDeletedItems++;
        if ($topDeleted) $deletedItemsBeforeCleanup++;
        if ($bottomDeleted) $deletedItemsBeforeCleanup++;
    }
}

// Now clean up outfits where BOTH items are deleted OR outfit is completely empty
$deletedOutfitsCount = 0;
foreach ($outfitsBeforeCleanup as $outfit) {
    $bothNull = is_null($outfit['top_item_id']) && is_null($outfit['bottom_item_id']);
    $topDeleted = !is_null($outfit['top_item_id']) && is_null($outfit['top_exists']);
    $bottomDeleted = !is_null($outfit['bottom_item_id']) && is_null($outfit['bottom_exists']);
    $bothDeleted = $topDeleted && $bottomDeleted;
    
    // Delete if completely empty OR both items deleted
    if ($bothNull || $bothDeleted) {
        $stmt = $pdo->prepare("DELETE FROM saved_outfits WHERE id = ?");
        $stmt->execute([$outfit['id']]);
        $deletedOutfitsCount++;
    }
}

// Fetch user's saved outfits with proper deleted item detection
$stmt = $pdo->prepare("
    SELECT so.*, 
           top.id as top_exists, top.name as top_name, top.image_path as top_image, 
           top.price as top_price, top.stock as top_stock,
           bottom.id as bottom_exists, bottom.name as bottom_name, bottom.image_path as bottom_image, 
           bottom.price as bottom_price, bottom.stock as bottom_stock
    FROM saved_outfits so
    LEFT JOIN items top ON so.top_item_id = top.id
    LEFT JOIN items bottom ON so.bottom_item_id = bottom.id
    WHERE so.user_id = ? 
    ORDER BY so.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$savedOutfits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check for deleted items in remaining outfits
$hasDeletedItems = ($deletedItemsBeforeCleanup > 0);
$deletedItemsCount = $deletedItemsBeforeCleanup;

// Fetch user's favorite items
$stmt = $pdo->prepare("
    SELECT i.*, c.name as category_name, c.gender
    FROM favorite_items fi
    JOIN items i ON fi.item_id = i.id
    JOIN categories c ON i.category_id = c.id
    WHERE fi.user_id = ? 
    ORDER BY fi.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$favoriteItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count statistics for the dashboard
$totalSavedOutfits = count($savedOutfits);
$totalFavorites = count($favoriteItems);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Outfit Chic Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'light-pink': '#F3CCDE',
                        'medium-pink': '#D6A8C4',
                        'mauve': '#BA88AE',
                        'purple': '#9E6899',
                        'deep-purple': '#5B3765',
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #9E6899 0%, #BA88AE 50%, #D6A8C4 100%);
        }
        
        .gradient-bg-reverse {
            background: linear-gradient(135deg, #D6A8C4 0%, #BA88AE 50%, #9E6899 100%);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(158, 104, 153, 0.2);
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .pulse-gentle {
            animation: pulseGentle 3s infinite;
        }
        
        @keyframes pulseGentle {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.9; }
        }
        
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(186, 136, 174, 0.1);
        }
        
        .sold-out-overlay {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.85), rgba(220, 38, 38, 0.9));
            backdrop-filter: blur(2px);
        }
        
        .out-of-stock-badge {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        .alert-slide {
            animation: slideInRight 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideInRight {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }

        .mobile-menu.active {
            max-height: 500px;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .modal-content {
            background: white;
            border-radius: 1.5rem;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.9);
            transition: transform 0.3s ease;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .modal-overlay.active .modal-content {
            transform: scale(1);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0) scale(1); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-10px) scale(1); }
            20%, 40%, 60%, 80% { transform: translateX(10px) scale(1); }
        }

        .shake {
            animation: shake 0.6s ease-in-out;
        }

        @media (max-width: 768px) {
            .card-hover:hover {
                transform: translateY(-4px) scale(1.01);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-light-pink via-pink-50 to-purple-50 min-h-screen">
    <!-- Deleted Items Modal -->
    <?php if ($hasDeletedItems || $deletedOutfitsCount > 0): ?>
    <div id="deletedModal" class="modal-overlay active">
        <div class="modal-content shake">
            <div class="text-center">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Items Removed by Administrator</h3>
                
                <?php if ($deletedOutfitsCount > 0): ?>
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4 rounded-lg text-left">
                    <p class="text-gray-700 mb-2">
                        <i class="fas fa-trash-alt text-red-500 mr-2"></i>
                        <strong><?php echo $deletedOutfitsCount; ?></strong> outfit<?php echo $deletedOutfitsCount > 1 ? 's have' : ' has'; ?> been automatically removed because <?php echo $deletedOutfitsCount > 1 ? 'all items were' : 'the item was'; ?> deleted.
                    </p>
                </div>
                <?php endif; ?>
                
                <?php if ($hasDeletedItems && $deletedOutfitsCount < $outfitsWithDeletedItems): ?>
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4 rounded-lg text-left">
                    <p class="text-gray-700 mb-2">
                        <i class="fas fa-exclamation-circle text-yellow-600 mr-2"></i>
                        Some items in <strong><?php echo ($outfitsWithDeletedItems - $deletedOutfitsCount); ?></strong> saved outfit<?php echo ($outfitsWithDeletedItems - $deletedOutfitsCount) > 1 ? 's' : ''; ?> have been deleted by an administrator.
                    </p>
                    <p class="text-gray-600 text-sm mt-2">
                        These items are marked as "Deleted Item". You can remove these outfits or keep them as reference.
                    </p>
                </div>
                <?php endif; ?>
                
                <button onclick="closeModal()" class="w-full bg-gradient-to-r from-purple to-mauve text-white px-8 py-3 rounded-full font-bold hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-check mr-2"></i>
                    I Understand
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Navigation -->
    <nav class="gradient-bg shadow-2xl sticky top-0 z-50 backdrop-blur-lg bg-opacity-95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="index.php" class="flex items-center space-x-2 md:space-x-3 group relative z-10">
                    <div class="w-10 h-10 md:w-14 md:h-14 rounded-full border-2 border-white/40 overflow-hidden group-hover:border-white transition-all duration-300 shadow-lg group-hover:shadow-2xl transform group-hover:scale-110">
                        <img src="FASHION/LOGO/finallogo.png" alt="Logo" class="w-full h-full object-cover">
                    </div>

                    <span class="text-white text-xs sm:text-sm md:text-xl font-bold tracking-wide drop-shadow-lg">Outfit Chic Fashion</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="home.php" class="text-white/90 hover:text-white flex items-center space-x-2 px-5 py-2.5 rounded-full hover:bg-white/15 transition-all duration-300 group backdrop-blur-sm">
                        <i class="fas fa-tshirt group-hover:scale-110 transition-transform"></i>
                        <span class="font-semibold">Style Outfits</span>
                    </a>
                    <div class="relative group">
                        <button class="text-white/90 hover:text-white flex items-center space-x-3 px-5 py-2.5 rounded-full hover:bg-white/15 transition-all duration-300 backdrop-blur-sm">
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <span class="font-semibold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-3 w-56 glass-effect rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 overflow-hidden">
                            <a href="logout.php" class="flex items-center space-x-3 px-5 py-4 text-gray-700 hover:bg-gradient-to-r hover:from-red-50 hover:to-pink-50 hover:text-red-600 transition-all duration-300 font-medium">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <button id="mobileMenuBtn" class="md:hidden text-white p-3 rounded-xl hover:bg-white/15 transition-all duration-300">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="mobile-menu md:hidden">
                <div class="py-4 space-y-2">
                    <a href="home.php" class="flex items-center space-x-3 text-white/90 hover:text-white px-4 py-3 rounded-xl hover:bg-white/15 transition-all duration-300">
                        <i class="fas fa-tshirt"></i>
                        <span class="font-semibold">Style Outfits</span>
                    </a>
                    <div class="flex items-center space-x-3 text-white/90 px-4 py-3">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <span class="font-semibold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    </div>
                    <a href="logout.php" class="flex items-center space-x-3 text-white/90 hover:text-white px-4 py-3 rounded-xl hover:bg-red-500/20 transition-all duration-300">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="font-semibold">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    <?php if (isset($_GET['message'])): ?>
        <div class="fixed top-20 md:top-24 right-4 md:right-6 z-50 alert-slide max-w-[calc(100vw-2rem)] md:max-w-none">
            <div class="glass-effect border-l-4 border-emerald-500 text-gray-800 px-4 md:px-6 py-3 md:py-4 rounded-2xl shadow-2xl flex items-center space-x-3 md:space-x-4 min-w-[250px] md:min-w-[300px]">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg flex-shrink-0">
                    <i class="fas fa-check text-white text-sm md:text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-emerald-700 text-xs md:text-sm">Success!</p>
                    <span class="font-medium text-gray-600 text-xs md:text-sm block truncate">
                        <?php 
                        if ($_GET['message'] === 'item_removed') {
                            echo 'Item removed from favorites!';
                        } elseif ($_GET['message'] === 'outfit_removed') {
                            echo 'Outfit removed successfully!';
                        }
                        ?>
                    </span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-10">
        <!-- Welcome Section -->
        <div class="gradient-bg rounded-2xl md:rounded-3xl p-6 md:p-10 mb-6 md:mb-10 text-white shadow-2xl fade-in relative overflow-hidden">
            <div class="flex items-center justify-between relative z-10">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 md:space-x-3 mb-2 md:mb-3">
                        <div class="w-1.5 h-1.5 md:w-2 md:h-2 bg-white rounded-full animate-pulse"></div>
                        <span class="text-white/80 font-medium text-xs md:text-sm tracking-wider uppercase">Welcome Back</span>
                    </div>
                    <h1 class="text-2xl md:text-5xl font-extrabold mb-2 md:mb-3 drop-shadow-lg break-words">Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! 👋</h1>
                    <p class="text-white/90 text-sm md:text-lg mb-4 md:mb-8 font-light leading-relaxed">Discover your personal style sanctuary.</p>
                    <a href="home.php" class="inline-flex items-center space-x-2 md:space-x-3 bg-white text-purple px-4 md:px-8 py-2.5 md:py-4 rounded-full text-sm md:text-base font-bold hover:bg-opacity-90 transform hover:scale-105 transition-all duration-300 shadow-2xl hover:shadow-3xl group">
                        <i class="fas fa-sparkles group-hover:rotate-12 transition-transform text-sm md:text-base"></i>
                        <span class="hidden sm:inline">Create New Outfit</span>
                        <span class="sm:hidden">Create Outfit</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform text-sm md:text-base"></i>
                    </a>
                </div>
                <div class="hidden lg:block flex-shrink-0 ml-4">
                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-2xl md:rounded-3xl bg-white/15 backdrop-blur-xl flex items-center justify-center shadow-2xl border border-white/20">
                        <i class="fas fa-user-circle text-4xl md:text-6xl text-white/90"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-8 mb-8 md:mb-12">
            <div class="glass-effect rounded-2xl md:rounded-3xl p-6 md:p-8 shadow-2xl card-hover fade-in">
                <div class="flex items-center justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-500 font-semibold text-xs md:text-sm uppercase tracking-wider mb-1 md:mb-2 truncate">Saved Outfits</p>
                        <h3 class="text-3xl md:text-5xl font-extrabold bg-gradient-to-r from-purple to-mauve bg-clip-text text-transparent mb-1 md:mb-2"><?php echo $totalSavedOutfits; ?></h3>
                        <p class="text-gray-600 text-xs md:text-sm font-medium">Your collections</p>
                    </div>
                    <div class="w-14 h-14 md:w-20 md:h-20 bg-gradient-to-br from-purple to-mauve rounded-xl md:rounded-2xl flex items-center justify-center shadow-xl pulse-gentle flex-shrink-0 ml-4">
                        <i class="fas fa-bookmark text-xl md:text-3xl text-white"></i>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl md:rounded-3xl p-6 md:p-8 shadow-2xl card-hover fade-in" style="animation-delay: 0.1s;">
                <div class="flex items-center justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-500 font-semibold text-xs md:text-sm uppercase tracking-wider mb-1 md:mb-2 truncate">Favorite Items</p>
                        <h3 class="text-3xl md:text-5xl font-extrabold bg-gradient-to-r from-pink-500 to-rose-500 bg-clip-text text-transparent mb-1 md:mb-2"><?php echo $totalFavorites; ?></h3>
                        <p class="text-gray-600 text-xs md:text-sm font-medium">Loved pieces</p>
                    </div>
                    <div class="w-14 h-14 md:w-20 md:h-20 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl md:rounded-2xl flex items-center justify-center shadow-xl pulse-gentle flex-shrink-0 ml-4" style="animation-delay: 0.5s;">
                        <i class="fas fa-heart text-xl md:text-3xl text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Saved Outfits Section -->
        <div class="mb-12 md:mb-16">
            <div class="flex items-center space-x-3 md:space-x-4 mb-6 md:mb-8 fade-in">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-purple to-mauve rounded-xl md:rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                    <i class="fas fa-bookmark text-white text-base md:text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl md:text-4xl font-extrabold bg-gradient-to-r from-purple to-mauve bg-clip-text text-transparent truncate">Saved Outfits</h2>
                    <p class="text-gray-600 font-medium text-sm md:text-base">Your curated style collections</p>
                </div>
            </div>
            
            <?php if (empty($savedOutfits)): ?>
                <div class="glass-effect rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden">
                    <div class="text-center py-12 md:py-20 px-4 md:px-8">
                        <div class="w-20 h-20 md:w-32 md:h-32 bg-gradient-to-br from-purple/10 to-mauve/20 rounded-full flex items-center justify-center mx-auto mb-6 md:mb-8 pulse-gentle">
                            <i class="fas fa-tshirt text-4xl md:text-6xl text-purple/40"></i>
                        </div>
                        <h3 class="text-xl md:text-3xl font-bold text-gray-800 mb-3 md:mb-4">No Saved Outfits Yet</h3>
                        <p class="text-gray-600 text-sm md:text-lg mb-6 md:mb-10 max-w-md mx-auto leading-relaxed">Begin your style journey by creating stunning outfit combinations!</p>
                        <a href="home.php" class="inline-flex items-center space-x-2 md:space-x-3 gradient-bg text-white px-6 md:px-10 py-3 md:py-4 rounded-full text-sm md:text-base font-bold hover:shadow-2xl transform hover:scale-105 transition-all duration-300 group">
                            <i class="fas fa-sparkles group-hover:rotate-12 transition-transform"></i>
                            <span class="hidden sm:inline">Create Your First Outfit</span>
                            <span class="sm:hidden">Create Outfit</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="grid gap-6 md:gap-8">
                    <?php foreach ($savedOutfits as $index => $outfit): ?>
                        <?php
                        // Check if items are deleted (has item_id but item doesn't exist)
                        $topDeleted = !is_null($outfit['top_item_id']) && is_null($outfit['top_exists']);
                        $bottomDeleted = !is_null($outfit['bottom_item_id']) && is_null($outfit['bottom_exists']);
                        ?>
                        <div class="glass-effect rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden card-hover fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                            <div class="gradient-bg-reverse p-4 md:p-6 text-white">
                                <div class="flex justify-between items-start md:items-center gap-4">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-lg md:text-2xl font-bold mb-1 truncate"><?php echo htmlspecialchars($outfit['name'] ?: 'Unnamed Outfit'); ?></h4>
                                        <p class="text-white/80 flex items-center space-x-2 text-xs md:text-sm">
                                            <i class="fas fa-calendar-alt"></i>
                                            <span class="truncate"><?php echo date('F j, Y', strtotime($outfit['created_at'])); ?></span>
                                        </p>
                                    </div>
                                    <a href="?remove_outfit=<?php echo $outfit['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to remove this outfit?')"
                                       class="bg-red-500 hover:bg-red-600 text-white p-3 md:p-4 rounded-xl md:rounded-2xl transition-all duration-300 hover:scale-110 shadow-lg group flex-shrink-0">
                                        <i class="fas fa-trash group-hover:rotate-12 transition-transform text-sm md:text-base"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="p-4 md:p-8">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-8">
                                    <?php if (!is_null($outfit['top_item_id'])): ?>
                                        <?php if ($topDeleted): ?>
                                            <!-- Top item deleted by admin -->
                                            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl md:rounded-3xl p-6 md:p-8 text-center border-2 border-red-200">
                                                <div class="w-20 h-20 md:w-24 md:h-24 bg-red-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                                    <i class="fas fa-trash-alt text-3xl md:text-4xl text-red-600"></i>
                                                </div>
                                                <h5 class="font-bold text-red-800 mb-2 text-base md:text-lg">Deleted Item</h5>
                                                <p class="text-red-600 text-xs md:text-sm mb-3">This item was removed by administrator</p>
                                                <span class="inline-block bg-red-500 text-white px-4 py-2 rounded-full text-xs md:text-sm font-bold">
                                                    <i class="fas fa-ban mr-1"></i>
                                                    No Longer Available
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <div class="relative group">
                                                <?php if ($outfit['top_stock'] <= 0): ?>
                                                    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/60 to-gray-800/70 rounded-2xl md:rounded-3xl flex items-center justify-center z-10 backdrop-blur-sm">
                                                        <div class="text-center px-4">
                                                            <div class="bg-red-500 text-white px-4 md:px-6 py-2 md:py-2.5 rounded-lg font-bold text-xs md:text-sm shadow-lg border-2 border-red-400">
                                                                <i class="fas fa-times-circle mr-1.5"></i>
                                                                OUT OF STOCK
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="bg-gradient-to-br from-purple/5 to-mauve/10 rounded-2xl md:rounded-3xl p-4 md:p-8 text-center border-2 border-purple/10 hover:border-purple/30 transition-all duration-300">
                                                    <img src="<?php echo htmlspecialchars($outfit['top_image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($outfit['top_name']); ?>"
                                                         class="w-24 h-24 md:w-32 md:h-32 object-contain mx-auto mb-4 md:mb-6 rounded-xl md:rounded-2xl drop-shadow-lg group-hover:scale-110 transition-transform duration-300">
                                                    <h5 class="font-bold text-gray-800 mb-2 md:mb-3 text-base md:text-lg truncate"><?php echo htmlspecialchars($outfit['top_name']); ?></h5>
                                                    <?php if ($outfit['top_price'] && $outfit['top_stock'] > 0): ?>
                                                        <p class="text-emerald-600 font-extrabold text-xl md:text-2xl">₱<?php echo number_format($outfit['top_price'], 2); ?></p>
                                                    <?php else: ?>
                                                        <p class="text-red-500 font-bold text-sm md:text-base">Price unavailable</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <?php if (!is_null($outfit['bottom_item_id'])): ?>
                                        <?php if ($bottomDeleted): ?>
                                            <!-- Bottom item deleted by admin -->
                                            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl md:rounded-3xl p-6 md:p-8 text-center border-2 border-red-200">
                                                <div class="w-20 h-20 md:w-24 md:h-24 bg-red-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                                    <i class="fas fa-trash-alt text-3xl md:text-4xl text-red-600"></i>
                                                </div>
                                                <h5 class="font-bold text-red-800 mb-2 text-base md:text-lg">Deleted Item</h5>
                                                <p class="text-red-600 text-xs md:text-sm mb-3">This item was removed by administrator</p>
                                                <span class="inline-block bg-red-500 text-white px-4 py-2 rounded-full text-xs md:text-sm font-bold">
                                                    <i class="fas fa-ban mr-1"></i>
                                                    No Longer Available
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <div class="relative group">
                                                <?php if ($outfit['bottom_stock'] <= 0): ?>
                                                    <div class="absolute inset-0 bg-gradient-to-br from-gray-900/60 to-gray-800/70 rounded-2xl md:rounded-3xl flex items-center justify-center z-10 backdrop-blur-sm">
                                                        <div class="text-center px-4">
                                                            <div class="bg-red-500 text-white px-4 md:px-6 py-2 md:py-2.5 rounded-lg font-bold text-xs md:text-sm shadow-lg border-2 border-red-400">
                                                                <i class="fas fa-times-circle mr-1.5"></i>
                                                                OUT OF STOCK
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="bg-gradient-to-br from-purple/5 to-mauve/10 rounded-2xl md:rounded-3xl p-4 md:p-8 text-center border-2 border-purple/10 hover:border-purple/30 transition-all duration-300">
                                                    <img src="<?php echo htmlspecialchars($outfit['bottom_image']); ?>" 
                                                         alt="<?php echo htmlspecialchars($outfit['bottom_name']); ?>"
                                                         class="w-24 h-24 md:w-32 md:h-32 object-contain mx-auto mb-4 md:mb-6 rounded-xl md:rounded-2xl drop-shadow-lg group-hover:scale-110 transition-transform duration-300">
                                                    <h5 class="font-bold text-gray-800 mb-2 md:mb-3 text-base md:text-lg truncate"><?php echo htmlspecialchars($outfit['bottom_name']); ?></h5>
                                                    <?php if ($outfit['bottom_price'] && $outfit['bottom_stock'] > 0): ?>
                                                        <p class="text-emerald-600 font-extrabold text-xl md:text-2xl">₱<?php echo number_format($outfit['bottom_price'], 2); ?></p>
                                                    <?php else: ?>
                                                        <p class="text-red-500 font-bold text-sm md:text-base">Price unavailable</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Favorite Items Section -->
        <div>
            <div class="flex items-center space-x-3 md:space-x-4 mb-6 md:mb-8 fade-in">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl md:rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                    <i class="fas fa-heart text-white text-base md:text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl md:text-4xl font-extrabold bg-gradient-to-r from-pink-500 to-rose-500 bg-clip-text text-transparent truncate">Favorite Items</h2>
                    <p class="text-gray-600 font-medium text-sm md:text-base">Your most loved pieces</p>
                </div>
            </div>
            
            <?php if (empty($favoriteItems)): ?>
                <div class="glass-effect rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden">
                    <div class="text-center py-12 md:py-20 px-4 md:px-8">
                        <div class="w-20 h-20 md:w-32 md:h-32 bg-gradient-to-br from-pink-100 to-rose-200 rounded-full flex items-center justify-center mx-auto mb-6 md:mb-8 pulse-gentle">
                            <i class="fas fa-heart text-4xl md:text-6xl text-pink-400"></i>
                        </div>
                        <h3 class="text-xl md:text-3xl font-bold text-gray-800 mb-3 md:mb-4">No Favorite Items Yet</h3>
                        <p class="text-gray-600 text-sm md:text-lg mb-6 md:mb-10 max-w-md mx-auto leading-relaxed">Discover beautiful pieces and add them to your favorites!</p>
                        <a href="home.php" class="inline-flex items-center space-x-2 md:space-x-3 gradient-bg text-white px-6 md:px-10 py-3 md:py-4 rounded-full text-sm md:text-base font-bold hover:shadow-2xl transform hover:scale-105 transition-all duration-300 group">
                            <i class="fas fa-sparkles group-hover:rotate-12 transition-transform"></i>
                            <span>Browse Items</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                    <?php foreach ($favoriteItems as $index => $item): ?>
                        <div class="glass-effect rounded-2xl md:rounded-3xl shadow-xl overflow-hidden card-hover fade-in relative" style="animation-delay: <?php echo $index * 0.05; ?>s;">
                            <?php if ($item['stock'] <= 0): ?>
                                <div class="absolute top-0 left-0 right-0 bottom-0 bg-gradient-to-br from-gray-900/60 to-gray-800/70 rounded-2xl md:rounded-3xl flex items-center justify-center z-10 backdrop-blur-sm">
                                    <div class="text-center px-4">
                                        <div class="bg-red-500 text-white px-4 md:px-6 py-2.5 md:py-3 rounded-lg font-bold text-xs md:text-sm shadow-lg border-2 border-red-400">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            OUT OF STOCK
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="bg-gradient-to-br from-purple/5 to-mauve/10 p-6 md:p-8 flex items-center justify-center min-h-[200px] md:min-h-[240px]">
                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                     class="w-full h-40 md:h-48 object-contain drop-shadow-lg transform group-hover:scale-105 transition-transform duration-300">
                            </div>
                            
                            <div class="p-4 md:p-6 text-center">
                                <h5 class="text-base md:text-lg font-bold text-gray-800 mb-3"><?php echo htmlspecialchars($item['name']); ?></h5>
                                
                                <div class="flex items-center justify-center mb-3">
                                    <span class="inline-flex items-center space-x-1.5 bg-purple/10 px-3 py-1.5 rounded-full text-xs md:text-sm">
                                        <i class="fas fa-tag text-purple"></i>
                                        <span class="font-semibold text-gray-700"><?php echo ucfirst($item['gender']); ?> <?php echo $item['category_name']; ?></span>
                                    </span>
                                </div>
                                
                                <?php if ($item['stock'] <= 0): ?>
                                    <p class="text-red-500 font-bold mb-3 flex items-center justify-center space-x-1.5 text-xs md:text-sm">
                                        <i class="fas fa-times-circle"></i>
                                        <span>Out of Stock</span>
                                    </p>
                                <?php else: ?>
                                    <p class="text-emerald-600 font-semibold mb-3 flex items-center justify-center space-x-1.5 text-xs md:text-sm">
                                        <i class="fas fa-check-circle"></i>
                                        <span>In Stock</span>
                                    </p>
                                <?php endif; ?>
                                
                                <p class="text-2xl md:text-3xl font-extrabold text-emerald-600 mb-4">₱<?php echo number_format($item['price'], 2); ?></p>
                                
                                <a href="?unfavorite=<?php echo $item['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to remove this item from favorites?')"
                                   class="w-full flex items-center justify-center space-x-2 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white px-4 py-2.5 md:py-3 rounded-full text-sm md:text-base font-bold transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-2xl group">
                                    <i class="fas fa-heart-broken group-hover:scale-110 transition-transform"></i>
                                    <span>Unfavorite</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <!-- Company Info -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="FASHION/LOGO/finallogo.png" 
                            alt="Outfit Chic Fashion Logo" 
                            class="w-10 h-10 rounded-full object-cover">
                        <span class="font-playfair font-semibold text-xl">Outfit Chic Fashion</span>
                    </div>
                    <p class="text-gray-400 mb-4 max-w-md">
                        Your trusted partner in discovering and expressing your unique style. We're here to make fashion accessible, enjoyable, and confidence-boosting for everyone.
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/profile.php?id=100063744714925" 
                        target="_blank" 
                        rel="noopener noreferrer" 
                        class="text-gray-400 hover:text-primary-400 transition-colors">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="font-playfair font-semibold text-lg mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="about.php" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; 2025 Outfit Chic Fashion. All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>

    <script>
        function closeModal() {
            const modal = document.getElementById('deletedModal');
            if (modal) {
                modal.classList.remove('active');
                setTimeout(() => {
                    modal.remove();
                }, 300);
            }
        }

        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIcon = mobileMenuBtn.querySelector('i');
        
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
            
            if (mobileMenu.classList.contains('active')) {
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-times');
            } else {
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            }
        });

        document.addEventListener('click', function(event) {
            const isClickInsideMenu = mobileMenu.contains(event.target);
            const isClickOnButton = mobileMenuBtn.contains(event.target);
            
            if (!isClickInsideMenu && !isClickOnButton && mobileMenu.classList.contains('active')) {
                mobileMenu.classList.remove('active');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            }
        });

        setTimeout(function() {
            const alert = document.querySelector('.alert-slide');
            if (alert) {
                alert.style.transform = 'translateX(120%)';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 400);
            }
        }, 5000);

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>