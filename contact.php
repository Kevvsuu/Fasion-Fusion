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
    <title>Contact - Outfit Chic Fashion</title>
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
                        'float': 'float 3s ease-in-out infinite'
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
                    <a href="index.php" class="text-gray-700 hover:text-primary-600 font-medium transition-colors duration-300 relative group">
                        Home
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="about.php" class="text-gray-700 hover:text-primary-600 font-medium transition-colors duration-300 relative group">
                        About
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="contact.php" class="text-primary-600 font-medium relative group">
                        Contact
                        <span class="absolute bottom-0 left-0 w-full h-0.5 bg-primary-600"></span>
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
                    <a href="index.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Home</a>
                    <a href="about.html" class="block text-gray-700 hover:text-primary-600 font-medium py-2">About</a>
                    <a href="contact.php" class="block text-primary-600 font-medium py-2">Contact</a>
                    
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
    <section class="hero-pattern relative overflow-hidden pt-32 pb-20">
        <!-- Background Elements -->
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-primary-200 rounded-full opacity-20 animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-48 h-48 bg-accent-200 rounded-full opacity-20 animate-float" style="animation-delay: 1s;"></div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="animate-fade-in-down">
                <h1 class="font-playfair text-5xl md:text-7xl font-bold mb-6 gradient-text leading-tight">
                    Contact Us
                </h1>
                <p class="font-dancing text-2xl md:text-3xl text-gray-600 mb-8">
                    We'd love to hear from you
                </p>
                <p class="font-inter text-lg text-gray-500 max-w-xl mx-auto leading-relaxed">
                    Get in touch with our team for any questions, suggestions, or styling consultations. We're here to help you discover your perfect style.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Visit Us Card -->
                <div class="group animate-fade-in-up">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-primary-100 to-primary-200 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-map-marker-alt text-primary-600 text-2xl"></i>
                        </div>
                        <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                            Visit Us
                        </h3>
                        <p class="font-inter text-gray-600 leading-relaxed text-lg">
                            A. Mabini St., City of Malolos, Bulacan
                        </p>
                        <div class="mt-6">
                            <a href="https://maps.app.goo.gl/agWyngu6NnpDXvTo7" 
                               target="_blank"
                               class="inline-flex items-center space-x-2 text-primary-600 hover:text-primary-700 font-medium transition-colors">
                                <span>View on Map</span>
                                <i class="fas fa-external-link-alt text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Call Us Card -->
                <div class="group animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-accent-100 to-accent-200 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fab fa-facebook-f text-accent-600 text-2xl"></i>
                        </div>
                        <h3 class="font-playfair text-2xl font-semibold text-gray-800 mb-4">
                            Reach Us
                        </h3>
                        <p class="font-inter text-gray-600 leading-relaxed text-lg mb-2">
                            Outfit Chic Fashion
                        </p>
                        <p class="font-inter text-gray-500 text-sm">
                            Monday–Friday, 9am–6pm
                        </p>
                        <div class="mt-6">
                            <a href="https://www.facebook.com/profile.php?id=100063744714925"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center space-x-2 text-accent-600 hover:text-accent-700 font-medium transition-colors">
                                <span>Visit Facebook</span>
                                <i class="fab fa-facebook-f text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Contact Methods -->


    <!-- Business Hours -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-800 mb-8">
                Business Hours
            </h2>
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8">
                <div class="flex justify-center">
                    <div class="text-center">
                        <h4 class="font-playfair text-xl font-semibold text-gray-800 mb-4">Store Hours</h4>
                        <div class="space-y-2 text-gray-600">
                            <p><span class="font-medium">Monday - Friday:</span> 9:00 AM - 6:00 PM</p>
                            <p><span class="font-medium">Saturday:</span> 10:00 AM - 5:00 PM</p>
                            <p><span class="font-medium">Sunday:</span> Closed</p>
                        </div>
                    </div>
                </div>
            </div>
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
    </script>
</body>
</html>