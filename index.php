<?php
session_start();
require_once 'config.php';

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
$fullName = $isLoggedIn ? $_SESSION['full_name'] : '';
$role = $isLoggedIn ? $_SESSION['role'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outfit Chic Fashion - Your Perfect Style Companion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Parisienne&family=Tangerine:wght@400;700&family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f9f5f8',
                            100: '#f3ccde',
                            200: '#d6a8c4',
                            300: '#ba88ae',
                            400: '#9e6899',
                            500: '#5b3765',
                            600: '#4d2e56',
                            700: '#3f2547',
                            800: '#311c38',
                            900: '#231329'
                        },
                        accent: {
                            50: '#fdf9fc',
                            100: '#f3ccde',
                            200: '#d6a8c4',
                            300: '#ba88ae',
                            400: '#9e6899',
                            500: '#826085',
                            600: '#6b4f6f',
                            700: '#543e59',
                            800: '#3d2d43',
                            900: '#261c2d'
                        }
                    },
                    fontFamily: {
                        'dancing': ['Dancing Script', 'cursive'],
                        'parisienne': ['Parisienne', 'cursive'],
                        'tangerine': ['Tangerine', 'cursive'],
                        'playfair': ['Playfair Display', 'serif'],
                        'inter': ['Inter', 'sans-serif']
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.8s ease-out',
                        'fade-in-down': 'fadeInDown 0.8s ease-out',
                        'scale-in': 'scaleIn 0.6s ease-out',
                        'float': 'float 3s ease-in-out infinite',
                        'slide-in-left': 'slideInLeft 0.8s ease-out',
                        'slide-in-right': 'slideInRight 0.8s ease-out'
                    }
                }
            }
        }
    </script>
    
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .glass-effect {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ba88ae, #5b3765);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(186, 136, 174, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(91, 55, 101, 0.1) 0%, transparent 50%);
        }

        .shimmer {
            position: relative;
            overflow: hidden;
        }

        .shimmer::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
    </style>
</head>
<body class="font-inter bg-gradient-to-br from-gray-50 to-white">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-effect">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                    <a href="index.php" class="flex items-center space-x-3 group">
                        <div class="relative">
                            <img src="FASHION/LOGO/finallogo.png" 
                                alt="Outfit Chic Fashion Logo" 
                                class="w-12 h-12 rounded-full object-cover ring-2 ring-primary-300 group-hover:ring-primary-400 transition-all duration-300 group-hover:scale-110">
                            <div class="absolute inset-0 rounded-full bg-primary-400 opacity-20 group-hover:opacity-30 transition-opacity"></div>
                        </div>
                        <span class="font-playfair font-semibold text-xl text-primary-700 group-hover:text-primary-600 transition-colors">
                            Outfit Chic Fashion
                        </span>
                    </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-primary-600 font-medium relative group">
                        Home
                        <span class="absolute bottom-0 left-0 w-full h-0.5 bg-primary-600"></span>
                    </a>
                    <a href="about.php" class="text-gray-700 hover:text-primary-600 font-medium transition-colors duration-300 relative group">
                        About
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="contact.php" class="text-gray-700 hover:text-primary-600 font-medium transition-colors duration-300 relative group">
                        Contact
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    
                    <?php if ($isLoggedIn): ?>
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-700 hover:text-primary-600 font-medium transition-colors duration-300">
                                <i class="fas fa-user-circle text-lg"></i>
                                <span><?php echo htmlspecialchars($fullName); ?></span>
                                <i class="fas fa-chevron-down text-xs group-hover:rotate-180 transition-transform duration-300"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 border border-gray-100">
                                <?php if ($role === 'user'): ?>
                                    <a href="user_dashboard.php" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition-colors rounded-t-xl">
                                        <i class="fas fa-tachometer-alt"></i>
                                        <span>Dashboard</span>
                                    </a>
                                <?php elseif ($role === 'admin'): ?>
                                    <a href="admin.php" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition-colors rounded-t-xl">
                                        <i class="fas fa-cog"></i>
                                        <span>Admin Panel</span>
                                    </a>
                                <?php endif; ?>
                                <a href="logout.php" class="flex items-center space-x-3 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors rounded-b-xl border-t border-gray-100">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="user_login.php" class="text-gray-700 hover:text-primary-600 font-medium transition-colors duration-300">
                            Login
                        </a>
                        <a href="register.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-full font-medium transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                            Sign Up
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <button class="lg:hidden text-gray-700 hover:text-primary-600 transition-colors" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div class="lg:hidden mt-4 hidden" id="mobile-menu">
                <div class="bg-white rounded-xl shadow-lg p-6 space-y-4">
                    <a href="index.php" class="block text-primary-600 font-medium py-2">Home</a>
                    <a href="about.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">About</a>
                    <a href="contact.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Contact</a>
                    
                    <?php if ($isLoggedIn): ?>
                        <div class="border-t pt-4">
                            <p class="text-gray-600 font-medium mb-2"><?php echo htmlspecialchars($fullName); ?></p>
                            <?php if ($role === 'user'): ?>
                                <a href="user_dashboard.php" class="block text-gray-700 hover:text-primary-600 py-2">Dashboard</a>
                            <?php elseif ($role === 'admin'): ?>
                                <a href="admin.php" class="block text-gray-700 hover:text-primary-600 py-2">Admin Panel</a>
                            <?php endif; ?>
                            <a href="logout.php" class="block text-red-600 hover:text-red-700 py-2">Logout</a>
                        </div>
                    <?php else: ?>
                        <div class="border-t pt-4 space-y-3">
                            <a href="user_login.php" class="block text-center text-gray-700 hover:text-primary-600 font-medium py-2">Login</a>
                            <a href="register.php" class="block text-center bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-full font-medium transition-colors">Sign Up</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center hero-pattern relative overflow-hidden pt-20">
        <!-- Animated Background Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary-200 rounded-full opacity-20 animate-float blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-accent-200 rounded-full opacity-20 animate-float blur-3xl" style="animation-delay: 1.5s;"></div>
        <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-primary-300 rounded-full opacity-10 animate-float blur-2xl" style="animation-delay: 0.5s;"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-center lg:text-left animate-slide-in-left">
                    <div class="inline-block mb-4 sm:mb-6">
                        <span class="bg-gradient-to-r from-primary-100 to-accent-100 text-primary-700 px-4 py-2 rounded-full text-xs sm:text-sm font-semibold inline-flex items-center gap-2">
                            <span>✨</span>
                            <span>Welcome to Pairfect</span>
                        </span>
                    </div>
                    
                    <h1 class="font-playfair text-5xl md:text-7xl font-bold mb-6 leading-tight">
                        Discover Your
                        <span class="gradient-text block">Perfect Style</span>
                    </h1>
                    
                    <p class="font-inter text-lg text-gray-600 mb-8 leading-relaxed max-w-xl">
                        Mix, match, and create stunning outfits tailored to your personality. Our intelligent platform helps you coordinate the perfect ensemble for every occasion.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <?php if ($isLoggedIn): ?>
                            <?php if ($role === 'user'): ?>
                                <a href="user_dashboard.php" 
                                   class="inline-flex items-center justify-center space-x-2 bg-gradient-to-r from-primary-600 to-accent-600 hover:from-primary-700 hover:to-accent-700 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl group">
                                    <span>Browse Catalog</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                            <?php else: ?>
                                <a href="admin.php" 
                                   class="inline-flex items-center justify-center space-x-2 bg-gradient-to-r from-primary-600 to-accent-600 hover:from-primary-700 hover:to-accent-700 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl group">
                                    <span>Admin Panel</span>
                                    <i class="fas fa-cog group-hover:rotate-45 transition-transform duration-300"></i>
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="home.php" 
                               class="inline-flex items-center justify-center space-x-2 bg-gradient-to-r from-primary-600 to-accent-600 hover:from-primary-700 hover:to-accent-700 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl group">
                                <span>Start Browsing</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                            <a href="about.php" 
                               class="inline-flex items-center justify-center space-x-2 bg-white hover:bg-gray-50 text-primary-700 px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 border-2 border-primary-200 hover:border-primary-300 group">
                                <span>Learn More</span>
                                <i class="fas fa-book-open group-hover:scale-110 transition-transform duration-300"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Trust Indicators -->
                    <div class="mt-12 flex items-center justify-center lg:justify-start gap-8 text-sm text-gray-500">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shopping-bag text-primary-500"></i>
                            <span>Physical Store</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-heart text-pink-500"></i>
                            <span>Save & Try</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-accent-500"></i>
                            <span>Malolos, Bulacan</span>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Image Showcase -->
                <div class="relative animate-slide-in-right">
                    <div class="relative">
                        <!-- Main Circle -->
                        <div class="w-full max-w-lg mx-auto aspect-square relative">
                            <div class="absolute inset-0 bg-gradient-to-br from-primary-200 to-accent-200 rounded-full opacity-30 animate-pulse"></div>
                            <div class="absolute inset-8 bg-gradient-to-br from-primary-300 to-accent-300 rounded-full opacity-20"></div>
                            
                            <!-- Center Logo -->
<!-- Center Logo -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="relative shimmer">
                                    <img src="FASHION/LOGO/finallogo.png" 
                                        alt="Outfit Chic Fashion" 
                                        class="w-64 h-64 rounded-full object-cover shadow-2xl ring-8 ring-white/50"
                                        style="clip-path: circle(50% at 50% 50%);">
                                </div>
                            </div>
                            
                            <!-- Floating Icons -->
                            <div class="absolute top-0 right-0 bg-white p-4 rounded-2xl shadow-xl animate-float">
                                <i class="fas fa-tshirt text-3xl text-primary-600"></i>
                            </div>
                            <div class="absolute bottom-0 left-0 bg-white p-4 rounded-2xl shadow-xl animate-float" style="animation-delay: 0.5s;">
                                <i class="fas fa-palette text-3xl text-accent-600"></i>
                            </div>
                            <div class="absolute top-1/4 left-0 bg-white p-3 rounded-xl shadow-lg animate-float" style="animation-delay: 1s;">
                                <i class="fas fa-heart text-2xl text-pink-500"></i>
                            </div>
                            <div class="absolute bottom-1/4 right-0 bg-white p-3 rounded-xl shadow-lg animate-float" style="animation-delay: 1.5s;">
                                <i class="fas fa-star text-2xl text-yellow-500"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    Why Choose <span class="gradient-text">Pairfect</span>?
                </h2>
                <p class="font-inter text-lg text-gray-600 max-w-2xl mx-auto">
                    Experience fashion coordination like never before with our innovative features designed to enhance your style journey.
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                <!-- Feature 1 -->
                <div class="group animate-fade-in-up">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-primary-100 to-primary-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <i class="fas fa-magic text-primary-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                                Smart Mix & Match
                            </h3>
                            <p class="font-inter text-gray-600 leading-relaxed">
                                Our intelligent algorithm suggests perfect outfit combinations based on your wardrobe, saving you time and boosting creativity.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="group animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-accent-100 to-accent-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <i class="fas fa-palette text-accent-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                                Color Coordination
                            </h3>
                            <p class="font-inter text-gray-600 leading-relaxed">
                                Get personalized color recommendations that complement your skin tone and enhance your natural beauty.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="group animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-pink-100 to-pink-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <i class="fas fa-heart text-pink-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                                Save Favorites
                            </h3>
                            <p class="font-inter text-gray-600 leading-relaxed">
                                Bookmark your favorite outfit combinations and create a personalized collection for quick access anytime.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="group animate-fade-in-up" style="animation-delay: 0.3s;">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <i class="fas fa-mobile-alt text-blue-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                                Easy to Use
                            </h3>
                            <p class="font-inter text-gray-600 leading-relaxed">
                                Intuitive interface designed for effortless navigation, making fashion coordination simple and enjoyable.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="group animate-fade-in-up" style="animation-delay: 0.4s;">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <i class="fas fa-clock text-green-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                                Save Time
                            </h3>
                            <p class="font-inter text-gray-600 leading-relaxed">
                                Reduce decision fatigue by quickly finding the perfect outfit for any occasion in seconds.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="group animate-fade-in-up" style="animation-delay: 0.5s;">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <i class="fas fa-user-friends text-purple-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                                Personal Style
                            </h3>
                            <p class="font-inter text-gray-600 leading-relaxed">
                                Express your unique personality through customized outfit recommendations tailored to your preferences.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-24 bg-gradient-to-br from-primary-50 to-accent-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    How <span class="gradient-text">Pairfect</span> Works
                </h2>
                <p class="font-inter text-lg text-gray-600 max-w-2xl mx-auto">
                    Get started in three simple steps and transform your fashion experience today.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Step 1 -->
                <div class="relative">
                    <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-600 to-accent-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                1
                            </div>
                        </div>
                        <div class="text-center mt-6">
                            <div class="w-20 h-20 bg-gradient-to-br from-primary-100 to-primary-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-user-plus text-primary-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">Create Account</h3>
                            <p class="text-gray-600 leading-relaxed">
                                Sign up in seconds and set up your personalized profile with your style preferences.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative">
                    <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-600 to-accent-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                2
                            </div>
                        </div>
                        <div class="text-center mt-6">
                            <div class="w-20 h-20 bg-gradient-to-br from-accent-100 to-accent-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-search text-accent-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">Browse Collection</h3>
                            <p class="text-gray-600 leading-relaxed">
                                Explore our extensive catalog of tops, bottoms, and accessories for every style.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative">
                    <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-600 to-accent-600 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                3
                            </div>
                        </div>
                        <div class="text-center mt-6">
                            <div class="w-20 h-20 bg-gradient-to-br from-pink-100 to-pink-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-star text-pink-600 text-3xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">Create & Save</h3>
                            <p class="text-gray-600 leading-relaxed">
                                Mix and match items to create your perfect outfits and save them for later.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Value Proposition Section -->
    <section class="py-20 bg-gradient-to-r from-primary-600 to-accent-600 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full translate-x-1/2 translate-y-1/2"></div>
        </div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-white mb-6">
                    Browse, Save, Visit Our Store
                </h2>
                <p class="text-primary-100 text-xl leading-relaxed mb-8">
                    Explore our collection online, save your favorite outfit combinations, and visit our physical store in Malolos, Bulacan to try them on and make your purchase. Your saved outfits help our staff assist you better!
                </p>
                <div class="grid md:grid-cols-3 gap-6 mt-12">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6">
                        <i class="fas fa-laptop text-4xl text-white mb-4"></i>
                        <h3 class="font-playfair text-xl font-semibold text-white mb-2">Browse Online</h3>
                        <p class="text-primary-100">Explore our catalog from anywhere</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6">
                        <i class="fas fa-bookmark text-4xl text-white mb-4"></i>
                        <h3 class="font-playfair text-xl font-semibold text-white mb-2">Save Favorites</h3>
                        <p class="text-primary-100">Create your perfect outfit combinations</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6">
                        <i class="fas fa-store text-4xl text-white mb-4"></i>
                        <h3 class="font-playfair text-xl font-semibold text-white mb-2">Visit Store</h3>
                        <p class="text-primary-100">Try on and purchase at our location</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-br from-primary-600 via-accent-600 to-primary-700 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-white rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-white rounded-full blur-3xl animate-float" style="animation-delay: 1s;"></div>
        </div>

        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="max-w-3xl mx-auto">
                <h2 class="font-playfair text-4xl md:text-6xl font-bold text-white mb-6">
                    Ready to Find Your Perfect Outfit?
                </h2>
                <p class="font-inter text-xl text-primary-100 mb-10 leading-relaxed">
                    Browse our collection online, save your favorite combinations, then visit our store in Malolos, Bulacan to try them on and complete your purchase!
                </p>
                
                <?php if (!$isLoggedIn): ?>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="register.php" 
                           class="inline-flex items-center justify-center space-x-2 bg-white hover:bg-gray-100 text-primary-700 px-10 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-xl group">
                            <span>Start Browsing</span>
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                        </a>
                        <a href="contact.php" 
                           class="inline-flex items-center justify-center space-x-2 bg-transparent hover:bg-white/10 text-white px-10 py-4 rounded-full font-semibold text-lg transition-all duration-300 border-2 border-white group">
                            <span>Visit Our Store</span>
                            <i class="fas fa-map-marker-alt group-hover:scale-110 transition-transform duration-300"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <?php if ($role === 'user'): ?>
                            <a href="user_dashboard.php" 
                               class="inline-flex items-center justify-center space-x-2 bg-white hover:bg-gray-100 text-primary-700 px-10 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-xl group">
                                <span>Browse Catalog</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                        <?php else: ?>
                            <a href="admin.php" 
                               class="inline-flex items-center justify-center space-x-2 bg-white hover:bg-gray-100 text-primary-700 px-10 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-xl group">
                                <span>Manage Catalog</span>
                                <i class="fas fa-cog group-hover:rotate-45 transition-transform duration-300"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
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

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            const isHidden = mobileMenu.classList.contains('hidden');
            
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                this.innerHTML = '<i class="fas fa-times text-xl"></i>';
            } else {
                mobileMenu.classList.add('hidden');
                this.innerHTML = '<i class="fas fa-bars text-xl"></i>';
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 100) {
                navbar.classList.add('bg-white/90');
                navbar.classList.remove('glass-effect');
            } else {
                navbar.classList.remove('bg-white/90');
                navbar.classList.add('glass-effect');
            }
        });

        // Animate stats on scroll
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-fade-in-up').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>