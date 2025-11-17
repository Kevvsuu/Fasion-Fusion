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
    <title>About - Outfit Chic Fashion</title>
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
                    <a href="about.php" class="text-primary-600 font-medium relative group">
                        About
                        <span class="absolute bottom-0 left-0 w-full h-0.5 bg-primary-600"></span>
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
                    <a href="index.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Home</a>
                    <a href="about.php" class="block text-primary-600 font-medium py-2">About</a>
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
    <section class="hero-pattern relative overflow-hidden pt-32 pb-20">
        <!-- Background Elements -->
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-primary-200 rounded-full opacity-20 animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-48 h-48 bg-accent-200 rounded-full opacity-20 animate-float" style="animation-delay: 1s;"></div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="animate-fade-in-down">
                <h1 class="font-playfair text-5xl md:text-7xl font-bold mb-6 gradient-text leading-tight">
                    About Us
                </h1>
                <p class="font-dancing text-2xl md:text-3xl text-gray-600 mb-8">
                    Redefining personal style through technology
                </p>
                <p class="font-inter text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
                    Discover the story behind Outfit Chic Fashion and our mission to revolutionize the way you approach personal styling and fashion coordination.
                </p>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Story Content -->
                <div class="animate-fade-in-up">
                    <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl p-8 shadow-lg border border-gray-100">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-primary-200 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-book-open text-primary-600 text-xl"></i>
                            </div>
                            <h2 class="font-playfair text-3xl font-bold text-gray-800">Our Story</h2>
                        </div>
                        <div class="space-y-6 text-gray-600 leading-relaxed">
                            <p>
                                Fashion has always been more than clothing—it's a reflection of personality, confidence, and creativity. At Outfit Chic Fashion, we recognized that many individuals struggle with mixing and matching outfits, as well as choosing colors that best complement their skin tone.
                            </p>
                            <p>
                                To address this challenge, we collaborated with Information Technology students <span class="font-semibold text-primary-600">Althea Marie Adriano</span> and <span class="font-semibold text-primary-600">Danielle Paulyn Felipe</span> to develop <span class="font-semibold text-primary-600">Pairfect</span>: A Web-Based Online Catalogue for Personalized Mix and Match Outfit Coordination for Outfit Chic Fashion.
                            </p>
                            <p>
                                Pairfect was created to make fashion decision-making easier and more enjoyable. By allowing users to experiment with outfit combinations digitally, the platform empowers individuals to confidently express their unique style before making real-world fashion choices.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Visual Element -->
                <div class="animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-primary-100 to-accent-100 rounded-2xl p-8 text-center">
                            <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                                <i class="fas fa-lightbulb text-primary-600 text-4xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-4">Innovation in Fashion</h3>
                            <p class="text-gray-600">
                                Combining technology with fashion expertise to create personalized styling solutions.
                            </p>
                        </div>
                        <!-- Decorative elements -->
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-primary-200 rounded-full opacity-30"></div>
                        <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-accent-200 rounded-full opacity-20"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-20 bg-gradient-to-br from-primary-50 to-accent-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    Our <span class="gradient-text">Mission & Vision</span>
                </h2>
                <p class="font-inter text-lg text-gray-600 max-w-2xl mx-auto">
                    Driven by purpose and guided by a clear vision for the future of fashion technology.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
                <!-- Mission Card -->
                <div class="group animate-fade-in-up">
                    <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-bullseye text-blue-600 text-2xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800">Our Mission</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            Our mission is to provide a user-friendly digital platform that helps individuals discover and experiment with mix-and-match outfit combinations while empowering them to find clothing styles and color palettes that complement their unique skin tone and personality. We aim to promote creativity and confidence in fashion by giving people the tools to explore their own styling choices and to strengthen Outfit Chic Fashion's commitment to making style guidance modern, innovative, and accessible through technology.
                        </p>
                    </div>
                </div>

                <!-- Vision Card -->
                <div class="group animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 h-full">
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-gradient-to-br from-purple-100 to-purple-200 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fas fa-eye text-purple-600 text-2xl"></i>
                            </div>
                            <h3 class="font-playfair text-2xl font-semibold text-gray-800">Our Vision</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            Our vision is to be a leading fashion partner that inspires confidence and self-expression by making outfit coordination simple, personalized, and accessible for everyone. We envision a world where technology seamlessly bridges the gap between personal style aspirations and practical fashion choices, empowering individuals to express their authentic selves through carefully curated and coordinated outfits.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    Our <span class="gradient-text">Core Values</span>
                </h2>
                <p class="font-inter text-lg text-gray-600 max-w-2xl mx-auto">
                    The principles that guide everything we do at Outfit Chic Fashion.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Innovation -->
                <div class="group text-center animate-fade-in-up">
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-20 h-20 bg-gradient-to-br from-orange-100 to-orange-200 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-rocket text-orange-600 text-2xl"></i>
                        </div>
                        <h3 class="font-playfair text-xl font-semibold text-gray-800 mb-4">Innovation</h3>
                        <p class="text-gray-600 leading-relaxed">
                            We embrace cutting-edge technology to revolutionize the fashion industry and create unique styling solutions.
                        </p>
                    </div>
                </div>

                <!-- Accessibility -->
                <div class="group text-center animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-20 h-20 bg-gradient-to-br from-green-100 to-green-200 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-universal-access text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="font-playfair text-xl font-semibold text-gray-800 mb-4">Accessibility</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Fashion should be accessible to everyone. We strive to make style guidance available to all, regardless of experience level.
                        </p>
                    </div>
                </div>

                <!-- Empowerment -->
                <div class="group text-center animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="w-20 h-20 bg-gradient-to-br from-pink-100 to-pink-200 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-crown text-pink-600 text-2xl"></i>
                        </div>
                        <h3 class="font-playfair text-xl font-semibold text-gray-800 mb-4">Empowerment</h3>
                        <p class="text-gray-600 leading-relaxed">
                            We believe fashion should boost confidence and help individuals express their authentic selves with pride.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Collaboration Section -->
    <section class="py-20 bg-gradient-to-r from-primary-600 to-accent-600">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center text-white">
                <h2 class="font-playfair text-4xl md:text-5xl font-bold mb-8">
                    Powered by Collaboration
                </h2>
                <p class="text-xl leading-relaxed mb-8 opacity-90">
                    Our success is built on meaningful partnerships with talented individuals who share our vision for the future of fashion technology.
                </p>
                
                <div class="grid md:grid-cols-2 gap-8 mt-12">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-code text-white text-xl"></i>
                        </div>
                        <h4 class="font-playfair text-xl font-semibold mb-2">Althea Marie Adriano</h4>
                        <p class="text-primary-100">IT Development Partner</p>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-laptop-code text-white text-xl"></i>
                        </div>
                        <h4 class="font-playfair text-xl font-semibold mb-2">Danielle Paulyn Felipe</h4>
                        <p class="text-primary-100">IT Development Partner</p>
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
    </script>
</body>
</html>