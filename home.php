<?php
session_start();
require_once 'config.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$isUser = $isLoggedIn && $_SESSION['role'] === 'user';
$isAdmin = $isLoggedIn && $_SESSION['role'] === 'admin';

// Fetch all items from database
$stmt = $pdo->query("
    SELECT i.*, c.name as category_name, c.gender, c.type 
    FROM items i 
    JOIN categories c ON i.category_id = c.id 
    ORDER BY c.gender, c.type, i.name
");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user's favorite items if logged in
$userFavorites = [];
if ($isUser) {
    $userId = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT item_id FROM favorite_items WHERE user_id = ?");
    $stmt->execute([$userId]);
    $userFavorites = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Organize items by gender and type
$organizedItems = [
    'female' => ['top' => [], 'bottom' => []],
    'male' => ['top' => [], 'bottom' => []]
];

foreach ($items as $item) {
    $gender = $item['gender'];
    $type = $item['type'];
    $organizedItems[$gender][$type][] = $item;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outfit Chic Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Parisienne&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Playfair+Display:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef5f9',
                            100: '#fde9f2',
                            200: '#fbd4e6',
                            300: '#F3CCDE',
                            400: '#e5a8c9',
                            500: '#D6A8C4',
                            600: '#BA88AE',
                            700: '#9E6899',
                            800: '#7d5279',
                            900: '#5B3765',
                        }
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'poppins': ['Poppins', 'sans-serif'],
                        'playfair': ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #BA88AE;
            border-radius: 10px;
        }
        
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #9E6899, #D6A8C4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(158, 104, 153, 0.2);
        }

        .clothing-layer {
            position: absolute;
            height: auto;
            object-fit: contain;
            transition: all 0.3s ease;
        }
        
        #top-layer { z-index: 3; }
        #bottom-layer { z-index: 2; }
        
        .inactive {
            display: none;
        }

        body {
            overflow-x: hidden;
        }

        .main-wrapper {
            display: flex;
            min-height: calc(100vh - 80px);
        }

        .left-section {
            width: 65%;
            padding: 1.5rem;
            overflow-y: auto;
        }

        .right-section {
            width: 35%;
            padding: 1.5rem;
            border-left: 1px solid rgba(186, 136, 174, 0.3);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 80px;
            height: calc(100vh - 80px);
        }



        .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .right-section > .relative {
            position: relative;
            width: 100%;
            max-width: 400px;
            aspect-ratio: 600 / 1500;
            margin: 0 auto 1.5rem auto; /* Added bottom margin */
        }

        @media (max-width: 1024px) {
            .right-section > .relative {
                max-width: 90%;
                min-width: 280px;
                margin-bottom: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .right-section > .relative {
                max-width: 85%;
                aspect-ratio: 9 / 16;
                margin-bottom: 1rem; /* Slightly less gap on mobile */
            }
        }

        @media (max-width: 1024px) {
            .main-wrapper {
                flex-direction: column;
            }
            
            .left-section, .right-section {
                width: 100%;
                border: none;
            }

            .right-section {
                border-top: 1px solid rgba(186, 136, 174, 0.3);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-pink-50 via-purple-50 to-violet-50 font-inter">
    <!-- Header -->
    <header class="fixed top-0 w-full z-50 glass-effect shadow-lg">
        <div class="container mx-auto px-4 sm:px-6 py-3 sm:py-4">
            <div class="flex items-center justify-between">
                <a href="index.php" class="flex items-center space-x-2 sm:space-x-3 group">
                    <div class="relative">
                        <img src="FASHION/LOGO/finallogo.png" 
                             alt="Logo" 
                             class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover ring-2 ring-primary-300 group-hover:ring-primary-400 transition-all">
                    </div>
                    <span class="font-playfair font-semibold text-base sm:text-lg md:text-xl text-primary-700">
                        Outfit Chic Fashion
                    </span>
                </a>

                <div class="hidden lg:flex items-center space-x-6">
                    <a href="index.php" class="text-gray-700 hover:text-primary-600 font-medium">Home</a>
                    <a href="about.php" class="text-gray-700 hover:text-primary-600 font-medium">About</a>
                    <a href="contact.php" class="text-gray-700 hover:text-primary-600 font-medium">Contact</a>
                    
                    <?php if ($isLoggedIn): 
                        $stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);
                        $fullName = $user['full_name'] ?? 'User';
                    ?>
                        <div class="relative group">
                            <button class="flex items-center space-x-2 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full">
                                <div class="w-8 h-8 bg-gradient-to-r from-pink-200 to-purple-200 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-primary-900 text-sm"></i>
                                </div>
                                <span class="font-medium text-sm"><?php echo htmlspecialchars($fullName); ?></span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            
                            <div class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                                <?php if ($_SESSION['role'] === 'user'): ?>
                                    <a href="user_dashboard.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-primary-50 rounded-t-xl">
                                        <i class="fas fa-tachometer-alt text-primary-600"></i>
                                        <span>Dashboard</span>
                                    </a>
                                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                                    <a href="admin.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-primary-50 rounded-t-xl">
                                        <i class="fas fa-cog text-primary-600"></i>
                                        <span>Admin Panel</span>
                                    </a>
                                <?php endif; ?>
                                <a href="logout.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-red-50 rounded-b-xl">
                                    <i class="fas fa-sign-out-alt text-red-500"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center space-x-3">
                            <a href="user_login.php" class="px-6 py-2 border-2 border-primary-600 text-primary-600 rounded-full hover:bg-primary-600 hover:text-white transition-all">Login</a>
                            <a href="register.php" class="px-6 py-2 bg-primary-600 text-white rounded-full hover:bg-primary-700 transition-all">Sign Up</a>
                        </div>
                    <?php endif; ?>
                </div>

                <button class="lg:hidden text-gray-700" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div class="lg:hidden mt-4 hidden" id="mobile-menu">
                <div class="bg-white rounded-xl shadow-lg p-6 space-y-4">
                    <a href="index.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Home</a>
                    <a href="about.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">About</a>
                    <a href="contact.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Contact</a>
                    
                    <?php if ($isLoggedIn): ?>
                        <div class="border-t pt-4 space-y-3">
                            <div class="flex items-center space-x-3 pb-2">
                                <div class="w-8 h-8 bg-gradient-to-r from-pink-200 to-purple-200 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-primary-900 text-sm"></i>
                                </div>
                                <span class="text-sm"><?php echo htmlspecialchars($fullName); ?></span>
                            </div>
                            <?php if ($_SESSION['role'] === 'user'): ?>
                                <a href="user_dashboard.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>
                            <?php elseif ($_SESSION['role'] === 'admin'): ?>
                                <a href="admin.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">
                                    <i class="fas fa-cog mr-2"></i>Admin Panel
                                </a>
                            <?php endif; ?>
                            <a href="logout.php" class="block text-red-600 font-medium py-2">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="border-t pt-4 space-y-3">
                            <a href="user_login.php" class="block text-center border-2 border-primary-600 text-primary-600 px-6 py-2.5 rounded-full">Login</a>
                            <a href="register.php" class="block text-center bg-primary-600 text-white px-6 py-2.5 rounded-full">Sign Up</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="pt-20 sm:pt-24">
        <div class="main-wrapper">
            <!-- Left Section -->
            <div class="left-section custom-scrollbar">
                <!-- Search Bar -->
                <div class="mb-6">
                    <div class="relative max-w-2xl mx-auto">
                        <div class="flex items-center bg-white rounded-full shadow-lg px-6 py-3">
                            <i class="fas fa-search text-gray-400 mr-3"></i>
                            <input type="text" 
                                   id="search-input"
                                   placeholder="Search clothing items..." 
                                   class="flex-1 bg-transparent border-none outline-none text-gray-700">
                            <i class="fas fa-times text-gray-400 ml-3 cursor-pointer hover:text-red-500 hidden" 
                               id="search-clear"></i>
                        </div>
                    </div>
                </div>

                <!-- Clothing Categories -->
                <div class="space-y-6">
                    <!-- Female Top Wear -->
                    <div class="category-section female-clothing bg-white/80 rounded-2xl p-6 shadow-lg" data-category="top">
                        <h2 class="text-2xl font-bold text-center mb-6 gradient-text font-poppins">
                            <i class="fas fa-tshirt mr-2"></i>Top Wear
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                            <?php foreach ($organizedItems['female']['top'] as $item): ?>
                                <div class="item-card relative bg-white rounded-xl p-4 cursor-pointer hover-lift border <?php echo $item['stock'] <= 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>" 
                                     data-path="<?php echo $item['image_path']; ?>"
                                     data-id="<?php echo $item['id']; ?>"
                                     data-name="<?php echo htmlspecialchars($item['name']); ?>">
                                    
                                    <?php if ($isUser && $item['stock'] > 0): ?>
                                        <div class="favorite-btn absolute top-2 right-2 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:scale-110 transition-all z-10 <?php echo in_array($item['id'], $userFavorites) ? 'text-red-500' : 'text-gray-400'; ?> hover:bg-red-50">
                                            <i class="<?php echo in_array($item['id'], $userFavorites) ? 'fas' : 'far'; ?> fa-heart text-sm"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="relative overflow-hidden rounded-lg mb-3">
                                        <img src="<?php echo $item['image_path']; ?>" 
                                             alt="<?php echo $item['name']; ?>"
                                             class="w-full h-24 object-contain">
                                        <?php if ($item['stock'] <= 0): ?>
                                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center rounded-lg">
                                                <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-bold">Sold Out</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-800 text-sm mb-1 truncate"><?php echo $item['name']; ?></div>
                                        <div class="text-primary-700 font-bold text-sm">₱<?php echo number_format($item['price'], 2); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Female Bottom Wear -->
                    <div class="category-section female-clothing bg-white/80 rounded-2xl p-6 shadow-lg" data-category="bottom">
                        <h2 class="text-2xl font-bold text-center mb-6 gradient-text font-poppins">
                            <i class="fas fa-tshirt mr-2"></i>Bottom Wear
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                            <?php foreach ($organizedItems['female']['bottom'] as $item): ?>
                                <div class="item-card relative bg-white rounded-xl p-4 cursor-pointer hover-lift border <?php echo $item['stock'] <= 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>" 
                                     data-path="<?php echo $item['image_path']; ?>"
                                     data-id="<?php echo $item['id']; ?>"
                                     data-name="<?php echo htmlspecialchars($item['name']); ?>">
                                    
                                    <?php if ($isUser && $item['stock'] > 0): ?>
                                        <div class="favorite-btn absolute top-2 right-2 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:scale-110 transition-all z-10 <?php echo in_array($item['id'], $userFavorites) ? 'text-red-500' : 'text-gray-400'; ?> hover:bg-red-50">
                                            <i class="<?php echo in_array($item['id'], $userFavorites) ? 'fas' : 'far'; ?> fa-heart text-sm"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="relative overflow-hidden rounded-lg mb-3">
                                        <img src="<?php echo $item['image_path']; ?>" 
                                             alt="<?php echo $item['name']; ?>"
                                             class="w-full h-24 object-contain">
                                        <?php if ($item['stock'] <= 0): ?>
                                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center rounded-lg">
                                                <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-bold">Sold Out</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-800 text-sm mb-1 truncate"><?php echo $item['name']; ?></div>
                                        <div class="text-primary-700 font-bold text-sm">₱<?php echo number_format($item['price'], 2); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Male Top Wear -->
                    <div class="category-section male-clothing inactive bg-white/80 rounded-2xl p-6 shadow-lg" data-category="top">
                        <h2 class="text-2xl font-bold text-center mb-6 gradient-text font-poppins">
                            <i class="fas fa-tshirt mr-2"></i>Top Wear
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                            <?php foreach ($organizedItems['male']['top'] as $item): ?>
                                <div class="item-card relative bg-white rounded-xl p-4 cursor-pointer hover-lift border <?php echo $item['stock'] <= 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>" 
                                     data-path="<?php echo $item['image_path']; ?>"
                                     data-id="<?php echo $item['id']; ?>"
                                     data-name="<?php echo htmlspecialchars($item['name']); ?>">
                                    
                                    <?php if ($isUser && $item['stock'] > 0): ?>
                                        <div class="favorite-btn absolute top-2 right-2 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:scale-110 transition-all z-10 <?php echo in_array($item['id'], $userFavorites) ? 'text-red-500' : 'text-gray-400'; ?> hover:bg-red-50">
                                            <i class="<?php echo in_array($item['id'], $userFavorites) ? 'fas' : 'far'; ?> fa-heart text-sm"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="relative overflow-hidden rounded-lg mb-3">
                                        <img src="<?php echo $item['image_path']; ?>" 
                                             alt="<?php echo $item['name']; ?>"
                                             class="w-full h-24 object-contain">
                                        <?php if ($item['stock'] <= 0): ?>
                                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center rounded-lg">
                                                <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-bold">Sold Out</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-800 text-sm mb-1 truncate"><?php echo $item['name']; ?></div>
                                        <div class="text-primary-700 font-bold text-sm">₱<?php echo number_format($item['price'], 2); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Male Bottom Wear -->
                    <div class="category-section male-clothing inactive bg-white/80 rounded-2xl p-6 shadow-lg" data-category="bottom">
                        <h2 class="text-2xl font-bold text-center mb-6 gradient-text font-poppins">
                            <i class="fas fa-tshirt mr-2"></i>Bottom Wear
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                            <?php foreach ($organizedItems['male']['bottom'] as $item): ?>
                                <div class="item-card relative bg-white rounded-xl p-4 cursor-pointer hover-lift border <?php echo $item['stock'] <= 0 ? 'opacity-50 cursor-not-allowed' : ''; ?>" 
                                     data-path="<?php echo $item['image_path']; ?>"
                                     data-id="<?php echo $item['id']; ?>"
                                     data-name="<?php echo htmlspecialchars($item['name']); ?>">
                                    
                                    <?php if ($isUser && $item['stock'] > 0): ?>
                                        <div class="favorite-btn absolute top-2 right-2 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:scale-110 transition-all z-10 <?php echo in_array($item['id'], $userFavorites) ? 'text-red-500' : 'text-gray-400'; ?> hover:bg-red-50">
                                            <i class="<?php echo in_array($item['id'], $userFavorites) ? 'fas' : 'far'; ?> fa-heart text-sm"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="relative overflow-hidden rounded-lg mb-3">
                                        <img src="<?php echo $item['image_path']; ?>" 
                                             alt="<?php echo $item['name']; ?>"
                                             class="w-full h-24 object-contain">
                                        <?php if ($item['stock'] <= 0): ?>
                                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center rounded-lg">
                                                <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-bold">Sold Out</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-800 text-sm mb-1 truncate"><?php echo $item['name']; ?></div>
                                        <div class="text-primary-700 font-bold text-sm">₱<?php echo number_format($item['price'], 2); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Section -->
            <div class="right-section">
                <!-- Gender Selector -->
                <div class="flex justify-center gap-4 mb-6">
                    <button class="avatar-gender-btn active px-8 py-3 bg-primary-700 text-white rounded-full font-medium hover:bg-primary-800 transition-all" 
                            data-gender="female">
                        <i class="fas fa-venus mr-2"></i>Female
                    </button>
                    <button class="avatar-gender-btn px-8 py-3 bg-white text-primary-700 rounded-full font-medium hover:bg-primary-100 transition-all border border-primary-200" 
                            data-gender="male">
                        <i class="fas fa-mars mr-2"></i>Male
                    </button>
                </div>
                
                <!-- Skin Selector -->
                <div class="flex justify-center gap-3 mb-6">
                    <button class="skin-btn active w-12 h-12 rounded-full border-4 border-primary-700 p-1 hover:scale-110 transition-all" 
                            data-skin="1">
                        <div class="w-full h-full rounded-full" style="background-color: #edddd1;"></div>
                    </button>
                    <button class="skin-btn w-12 h-12 rounded-full border-4 border-transparent hover:border-primary-500 p-1 hover:scale-110 transition-all" 
                            data-skin="2">
                        <div class="w-full h-full rounded-full" style="background-color: #F3cfbb;"></div>
                    </button>
                    <button class="skin-btn w-12 h-12 rounded-full border-4 border-transparent hover:border-primary-500 p-1 hover:scale-110 transition-all" 
                            data-skin="3">
                        <div class="w-full h-full rounded-full" style="background-color: #f1c27d;"></div>
                    </button>
                    <button class="skin-btn w-12 h-12 rounded-full border-4 border-transparent hover:border-primary-500 p-1 hover:scale-110 transition-all" 
                            data-skin="4">
                        <div class="w-full h-full rounded-full" style="background-color: #8d5524;"></div>
                    </button>
                </div>

                <!-- Avatar Box -->
                <div class="relative flex-1 flex items-center justify-center bg-white/90 rounded-2xl shadow-2xl overflow-hidden mb-6">
                    <!-- Female avatars -->
                    <img src="FASHION/avatar/favtarskin3.png" class="avatar-img object-contain" id="female-skin1">
                    <img src="FASHION/avatar/favtarskin2.png" class="avatar-img inactive object-contain" id="female-skin2">
                    <img src="FASHION/avatar/favtarskin4.png" class="avatar-img inactive object-contain" id="female-skin3">
                    <img src="FASHION/avatar/favtarskin1.png" class="avatar-img inactive object-contain" id="female-skin4">
                    
                    <!-- Male avatars -->
                    <img src="FASHION/avatar/mavtarskin3.png" class="avatar-img inactive object-contain" id="male-skin1">
                    <img src="FASHION/avatar/mavtarskin2.png" class="avatar-img inactive object-contain" id="male-skin2">
                    <img src="FASHION/avatar/mavtarskin4.png" class="avatar-img inactive object-contain" id="male-skin3">
                    <img src="FASHION/avatar/mavtarskin1.png" class="avatar-img inactive object-contain" id="male-skin4">
                    
                    <!-- Clothing layers -->
                    <img id="top-layer" class="clothing-layer inactive" src="" alt="Top Wear">
                    <img id="bottom-layer" class="clothing-layer inactive" src="" alt="Bottom Wear">
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button id="random-outfit-btn" class="flex-1 px-4 py-3 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all hover:scale-105">
                        <i class="fas fa-random mr-2"></i>Random
                    </button>
                    <button id="save-outfit-btn" class="flex-1 px-4 py-3 bg-gradient-to-r from-primary-700 to-primary-800 text-white rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all hover:scale-105">
                        <i class="fas fa-save mr-2"></i>Save
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Save Outfit Modal -->
    <div id="saveOutfitModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 opacity-0 invisible transition-all duration-300 px-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform scale-95 transition-all duration-300">
            <div class="p-8">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-primary-600 to-primary-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-save text-white text-xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold gradient-text">Save Outfit</h4>
                    <p class="text-gray-600 mt-2">Give your outfit a memorable name</p>
                </div>
                
                <div class="mb-6">
                    <input type="text" 
                           id="outfit-name" 
                           class="w-full px-4 py-3 border-2 border-primary-200 rounded-xl focus:border-primary-600 focus:ring-4 focus:ring-primary-100 outline-none" 
                           placeholder="Enter outfit name...">
                </div>
                
                <div class="flex gap-3">
                    <button id="cancel-save" class="flex-1 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium">
                        Cancel
                    </button>
                    <button id="confirm-save" class="flex-1 px-6 py-3 bg-gradient-to-r from-primary-700 to-primary-800 text-white rounded-xl font-medium">
                        Save Outfit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Required Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 opacity-0 invisible transition-all duration-300 px-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform scale-95 transition-all duration-300">
            <div class="p-8 text-center">
                <div class="mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-lock text-white text-xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-800">Login Required</h4>
                    <p class="text-gray-600 mt-2">Please log in to save outfits and add favorites</p>
                </div>
                
                <div class="flex gap-3 mb-4">
                    <a href="user_login.php" class="flex-1 px-6 py-3 bg-gradient-to-r from-primary-700 to-primary-800 text-white rounded-xl font-medium text-center transition-all duration-300 hover:from-primary-800 hover:to-primary-900">
                        Login
                    </a>
                    <a href="register.php" class="flex-1 px-6 py-3 bg-gradient-to-r from-primary-700 to-primary-800 text-white rounded-xl font-medium text-center transition-all duration-300 hover:from-primary-800 hover:to-primary-900">
                        Sign Up
                    </a>
                </div>



                
                <button id="closeModal" class="text-gray-500 hover:text-gray-700">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentGender = 'female';
        let selectedTop = null;
        let selectedBottom = null;
        let currentSkin = '1';
        let isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
        let isUser = <?php echo $isUser ? 'true' : 'false'; ?>;

        const allItems = <?php echo json_encode($organizedItems); ?>;

        function getPositionSettings() {
            const width = window.innerWidth;
            
            const isMobile = width <= 640;        // Phones
            const isTablet = width > 640 && width <= 1024;  // Tablets
            const isDesktop = width > 1024;       // ALL laptops and desktop monitors
            
            return {
                female: {
                    top: { 
                        top: isMobile ? '-0.9%' : isTablet ? '1%' : '0.3%',      // Desktop = laptops + monitors
                        width: isMobile ? '70%' : isTablet ? '40%' : '65.8%'
                    },
                    bottom: { 
                        top: isMobile ? '-1%' : isTablet ? '2%' : '-1.5%',
                        width: isMobile ? '68.7%' : isTablet ? '39%' : '70%'
                    }
                },
                male: {
                    top: { 
                        top: isMobile ? '15%' : isTablet ? '16%' : '18%',
                        width: isMobile ? '78%' : isTablet ? '76%' : '75%'
                    },
                    bottom: { 
                        top: isMobile ? '45%' : isTablet ? '44.5%' : '44%',
                        width: isMobile ? '75%' : isTablet ? '72%' : '70%'
                    }
                }
            };
        }

        const searchInput = document.getElementById('search-input');
        const searchClear = document.getElementById('search-clear');
        const genderButtons = document.querySelectorAll('.avatar-gender-btn');
        const topLayer = document.getElementById('top-layer');
        const bottomLayer = document.getElementById('bottom-layer');
        const loginModal = document.getElementById('loginModal');
        const saveOutfitModal = document.getElementById('saveOutfitModal');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        document.addEventListener('DOMContentLoaded', function() {
            initializePage();
            setupEventListeners();
        });

        function setupEventListeners() {
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }

            genderButtons.forEach(button => {
                button.addEventListener('click', function() {
                    genderButtons.forEach(btn => {
                        btn.classList.remove('active', 'bg-primary-700', 'text-white');
                        btn.classList.add('bg-white', 'text-primary-700', 'border', 'border-primary-200');
                    });
                    
                    this.classList.add('active', 'bg-primary-700', 'text-white');
                    this.classList.remove('bg-white', 'text-primary-700', 'border', 'border-primary-200');
                    
                    currentGender = this.dataset.gender;
                    
                    if (searchInput) {
                        searchInput.value = '';
                        resetSearch();
                    }
                    
                    clearAllSelections();
                    updateAvatarVisibility();
                    updateClothingVisibility();
                });
            });

            document.querySelectorAll('.skin-btn').forEach(button => {
                button.addEventListener('click', function() {
                    document.querySelectorAll('.skin-btn').forEach(btn => {
                        btn.classList.remove('active', 'border-primary-700');
                        btn.classList.add('border-transparent');
                    });
                    
                    this.classList.add('active', 'border-primary-700');
                    this.classList.remove('border-transparent');
                    
                    currentSkin = this.dataset.skin;
                    updateAvatarVisibility();
                });
            });
            
            document.querySelectorAll('.item-card').forEach(card => {
                card.addEventListener('click', function() {
                    if (this.classList.contains('opacity-50') || this.classList.contains('cursor-not-allowed')) {
                        showNotification('This item is out of stock', 'error');
                        return;
                    }
                    
                    const category = this.closest('.category-section').dataset.category;
                    const clothingPath = this.dataset.path;
                    
                    if (this.classList.contains('active')) {
                        this.classList.remove('active', 'ring-4', 'ring-primary-200', 'bg-primary-50');
                        clearSelection(category);
                    } else {
                        document.querySelectorAll(`.category-section[data-category="${category}"] .item-card`)
                            .forEach(c => c.classList.remove('active', 'ring-4', 'ring-primary-200', 'bg-primary-50'));
                        
                        this.classList.add('active', 'ring-4', 'ring-primary-200', 'bg-primary-50');
                        setSelection(category, clothingPath);
                    }
                    
                    applyOutfit();
                });
            });
            
            if (searchInput) {
                searchInput.addEventListener('input', performSearch);
            }
            if (searchClear) {
                searchClear.addEventListener('click', resetSearch);
            }
            
            document.getElementById('random-outfit-btn').addEventListener('click', generateRandomOutfit);
            document.getElementById('save-outfit-btn').addEventListener('click', handleSaveOutfit);
            document.getElementById('confirm-save').addEventListener('click', confirmSaveOutfit);
            document.getElementById('cancel-save').addEventListener('click', hideSaveOutfitModal);
            document.getElementById('closeModal').addEventListener('click', () => hideModal('loginModal'));
            
            document.querySelectorAll('.favorite-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    
                    const card = this.closest('.item-card');
                    if (card.classList.contains('opacity-50')) {
                        showNotification('This item is out of stock', 'error');
                        return;
                    }
                    
                    if (!isUser) {
                        showModal('loginModal');
                        return;
                    }
                    
                    const itemId = card.dataset.id;
                    toggleFavorite(itemId, card, this);
                });
            });

            [loginModal, saveOutfitModal].forEach(modal => {
                if (modal) {
                    modal.addEventListener('click', function(e) {
                        if (e.target === this) {
                            hideModal(this.id);
                        }
                    });
                }
            });
        }

        function showModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('opacity-0', 'invisible');
                modal.classList.add('opacity-100', 'visible');
                modal.querySelector('.transform').classList.remove('scale-95');
                modal.querySelector('.transform').classList.add('scale-100');
            }
        }

        function hideModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.querySelector('.transform').classList.add('scale-95');
                modal.querySelector('.transform').classList.remove('scale-100');
                setTimeout(() => {
                    modal.classList.add('opacity-0', 'invisible');
                    modal.classList.remove('opacity-100', 'visible');
                }, 200);
            }
        }

        function showSaveOutfitModal() {
            showModal('saveOutfitModal');
            document.getElementById('outfit-name').value = '';
            document.getElementById('outfit-name').focus();
        }

        function hideSaveOutfitModal() {
            hideModal('saveOutfitModal');
        }

        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-20 right-4 z-50 px-6 py-4 rounded-xl shadow-lg text-white font-medium ${
                type === 'error' ? 'bg-red-500' : type === 'success' ? 'bg-green-500' : 'bg-blue-500'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 3000);
        }

        function handleSaveOutfit() {
            if (!isUser) {
                showModal('loginModal');
                return;
            }
            
            if (!selectedTop && !selectedBottom) {
                showNotification('Please select at least one item', 'error');
                return;
            }
            
            showSaveOutfitModal();
        }

        function confirmSaveOutfit() {
            const outfitName = document.getElementById('outfit-name').value.trim();
            
            if (!outfitName) {
                showNotification('Please enter an outfit name', 'error');
                return;
            }
            
            const topItemId = selectedTop ? getItemIdFromPath(selectedTop) : null;
            const bottomItemId = selectedBottom ? getItemIdFromPath(selectedBottom) : null;
            
            saveOutfit(outfitName, topItemId, bottomItemId);
        }

        function getItemIdFromPath(path) {
            const itemCard = document.querySelector(`.item-card[data-path="${path}"]`);
            return itemCard ? itemCard.dataset.id : null;
        }

        function clearAllSelections() {
            document.querySelectorAll('.item-card.active').forEach(card => {
                card.classList.remove('active', 'ring-4', 'ring-primary-200', 'bg-primary-50');
            });
            
            selectedTop = null;
            selectedBottom = null;
            
            [topLayer, bottomLayer].forEach(layer => {
                if (layer) {
                    layer.classList.add('inactive');
                    layer.src = '';
                }
            });
        }

        function saveOutfit(name, topItemId, bottomItemId) {
            fetch('save_outfit.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    name: name,
                    top_item_id: topItemId || '',
                    bottom_item_id: bottomItemId || ''
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Outfit saved successfully!', 'success');
                    hideSaveOutfitModal();
                } else {
                    showNotification('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                showNotification('An error occurred', 'error');
            });
        }

        function toggleFavorite(itemId, card, button) {
            const formData = new FormData();
            formData.append('item_id', itemId);
            
            fetch('favorite_item.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    button.classList.toggle('text-red-500');
                    button.classList.toggle('text-gray-400');
                    
                    const heartIcon = button.querySelector('i');
                    heartIcon.classList.toggle('far');
                    heartIcon.classList.toggle('fas');
                    
                    showNotification(data.message, 'success');
                } else {
                    showNotification('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                showNotification('An error occurred', 'error');
            });
        }

        function generateRandomOutfit() {
            const currentGenderItems = allItems[currentGender];
            clearAllSelections();
            
            const availableTops = currentGenderItems.top.filter(item => item.stock > 0);
            const availableBottoms = currentGenderItems.bottom.filter(item => item.stock > 0);
            
            if (availableTops.length === 0 && availableBottoms.length === 0) {
                showNotification('No items available in stock', 'error');
                return;
            }
            
            if (availableTops.length > 0) {
                const randomTop = availableTops[Math.floor(Math.random() * availableTops.length)];
                const topCard = document.querySelector(`.item-card[data-id="${randomTop.id}"]`);
                if (topCard) {
                    topCard.classList.add('active', 'ring-4', 'ring-primary-200', 'bg-primary-50');
                    selectedTop = randomTop.image_path;
                }
            }
            
            if (availableBottoms.length > 0) {
                const randomBottom = availableBottoms[Math.floor(Math.random() * availableBottoms.length)];
                const bottomCard = document.querySelector(`.item-card[data-id="${randomBottom.id}"]`);
                if (bottomCard) {
                    bottomCard.classList.add('active', 'ring-4', 'ring-primary-200', 'bg-primary-50');
                    selectedBottom = randomBottom.image_path;
                }
            }
            
            applyOutfit();
            showNotification('Random outfit generated!', 'success');
        }

        function initializePage() {
            updateAvatarVisibility();
            updateClothingVisibility();
        }

        function updateAvatarVisibility() {
            document.querySelectorAll('.avatar-img').forEach(img => {
                img.classList.add('inactive');
            });
            
            const avatarId = `${currentGender}-skin${currentSkin}`;
            const avatar = document.getElementById(avatarId);
            if (avatar) {
                avatar.classList.remove('inactive');
            }
        }

        function updateClothingVisibility() {
            document.querySelectorAll('.category-section').forEach(section => {
                if (section.classList.contains(`${currentGender}-clothing`)) {
                    section.classList.remove('inactive');
                } else {
                    section.classList.add('inactive');
                }
            });
        }

        function setSelection(category, path) {
            if (category === 'top') {
                selectedTop = path;
            } else if (category === 'bottom') {
                selectedBottom = path;
            }
        }

        function clearSelection(category) {
            if (category === 'top') {
                selectedTop = null;
            } else if (category === 'bottom') {
                selectedBottom = null;
            }
        }

        function applyOutfit() {
            [topLayer, bottomLayer].forEach(layer => {
                if (layer) layer.classList.add('inactive');
            });
            
            if (selectedTop && topLayer) {
                topLayer.src = selectedTop;
                topLayer.classList.remove('inactive');
                applyPositioning(topLayer, 'top');
            }
            
            if (selectedBottom && bottomLayer) {
                bottomLayer.src = selectedBottom;
                bottomLayer.classList.remove('inactive');
                applyPositioning(bottomLayer, 'bottom');
            }
        }

        function applyPositioning(layer, type) {
            const positionSettings = getPositionSettings(); // Get dynamic settings based on screen size
            const settings = positionSettings[currentGender][type];
            if (settings) {
                layer.style.top = settings.top;
                layer.style.width = settings.width;
                layer.style.left = '50%';
                layer.style.transform = 'translateX(-50%)';
            }
        }

        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            if (searchClear) {
                searchClear.classList.toggle('hidden', !searchTerm);
            }
            
            document.querySelectorAll('.item-card').forEach(card => {
                const itemName = card.dataset.name.toLowerCase();
                const isCurrentGender = card.closest('.category-section').classList.contains(`${currentGender}-clothing`);
                const matchesSearch = itemName.includes(searchTerm);
                
                card.style.display = (isCurrentGender && matchesSearch) ? 'block' : 'none';
            });
        }

        function resetSearch() {
            if (searchInput) {
                searchInput.value = '';
            }
            if (searchClear) {
                searchClear.classList.add('hidden');
            }
            
            document.querySelectorAll('.item-card').forEach(card => {
                const isCurrentGender = card.closest('.category-section').classList.contains(`${currentGender}-clothing`);
                card.style.display = isCurrentGender ? 'block' : 'none';
            });
        }

        window.addEventListener('resize', function() {
            if (selectedTop || selectedBottom) {
                applyOutfit(); // Re-apply with new positions
            }
        });
    </script>
</body>
</html>