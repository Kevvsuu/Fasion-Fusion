<?php
// Check if session is already active before starting
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'user') {
    header('Location: user_dashboard.php');
    exit();
}

$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? $_SESSION['username'] : '';
$fullName = $isLoggedIn ? $_SESSION['full_name'] : '';
$role = $isLoggedIn ? $_SESSION['role'] : '';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND role = 'user'");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            header('Location: user_dashboard.php');
            exit();
        } else {
            $error = "Invalid username/email or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Outfit Chic Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                        'bounce-gentle': 'bounceGentle 2s ease-in-out infinite',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #5B3765 0%, #9E6899 50%, #D6A8C4 100%);
        }
        
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-15px) rotate(2deg); }
            66% { transform: translateY(-8px) rotate(-1deg); }
        }
        
        @keyframes glow {
            from { box-shadow: 0 0 20px rgba(158, 104, 153, 0.3); }
            to { box-shadow: 0 0 30px rgba(158, 104, 153, 0.6), 0 0 40px rgba(186, 136, 174, 0.4); }
        }
        
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes bounceGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        .input-focus:focus {
            border-color: #BA88AE;
            box-shadow: 0 0 0 3px rgba(186, 136, 174, 0.1);
        }
        
        .btn-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(158, 104, 153, 0.4);
        }
        
        .pattern-dots {
            background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 25px 25px;
        }
        
        .floating-shape {
            position: absolute;
            opacity: 0.08;
            animation: float 10s ease-in-out infinite;
        }
        
        .welcome-animation {
            background: linear-gradient(-45deg, #5B3765, #9E6899, #D6A8C4, #BA88AE);
            background-size: 400% 400%;
            animation: gradientShift 8s ease infinite;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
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
                    <a href="contact.php" class="text-gray-700 hover:text-primary-600 font-medium transition-colors duration-300 relative group">
                        Contact
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    
                    <a href="register.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-full font-medium transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                        Sign Up
                    </a>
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
                    <a href="about.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">About</a>
                    <a href="contact.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Contact</a>
                    <div class="border-t pt-4 space-y-3">
                        <a href="register.php" class="block text-center bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-full font-medium transition-colors">Sign Up</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Form Section -->
    <section class="gradient-bg min-h-screen flex items-center justify-center p-4 pattern-dots relative overflow-hidden pt-24">
        <!-- Floating Background Shapes -->
        <div class="floating-shape top-16 left-12 w-24 h-24 bg-white rounded-full" style="animation-delay: 0s;"></div>
        <div class="floating-shape top-48 right-16 w-20 h-20 bg-white rounded-lg rotate-45" style="animation-delay: 3s;"></div>
        <div class="floating-shape bottom-32 left-24 w-16 h-16 bg-white rounded-full" style="animation-delay: 6s;"></div>
        <div class="floating-shape bottom-48 right-32 w-28 h-28 bg-white rounded-lg rotate-12" style="animation-delay: 1.5s;"></div>
        <div class="floating-shape top-1/3 right-1/4 w-12 h-12 bg-white rounded-full" style="animation-delay: 4.5s;"></div>
        
        <div class="w-full max-w-md mx-auto animate-slide-up">
            <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden animate-glow">
                <!-- Header Section -->
                <div class="welcome-animation px-6 py-8 text-center text-white relative overflow-hidden">
                    <div class="absolute inset-0 shimmer opacity-30"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full border-4 border-white/40 overflow-hidden shadow-2xl animate-bounce-gentle">
                            <img src="FASHION/LOGO/finallogo.png" alt="Outfit Chic Fashion" class="w-full h-full object-cover">
                        </div>
                        <h1 class="text-2xl font-bold mb-2 tracking-tight">Welcome Back!</h1>
                        <p class="text-white/90 text-base font-light">Sign in to continue your style journey</p>
                        <div class="flex items-center justify-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-white/70 rounded-full animate-pulse"></div>
                            <div class="w-2 h-2 bg-white/70 rounded-full animate-pulse" style="animation-delay: 0.3s;"></div>
                            <div class="w-2 h-2 bg-white/70 rounded-full animate-pulse" style="animation-delay: 0.6s;"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Form Section -->
                <div class="p-6">
                    <!-- Error Message -->
                    <?php if ($error): ?>
                        <div class="mb-4 bg-red-50 border-l-4 border-red-500 rounded-lg p-3 animate-fade-in">
                            <div class="flex items-center space-x-3">
                                <div class="w-7 h-7 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-white text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-red-800 font-semibold text-sm">Login Failed</p>
                                    <p class="text-red-600 text-sm"><?php echo htmlspecialchars($error); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="space-y-4" id="loginForm">
                        <!-- Username/Email Field -->
                        <div class="space-y-1.5">
                            <label for="username" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                <i class="fas fa-user text-primary-700"></i>
                                <span>Username or Email</span>
                            </label>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                   class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl input-focus transition-all duration-300 font-medium text-gray-800 placeholder-gray-400 text-sm"
                                   placeholder="Enter your username or email"
                                   required>
                        </div>
                        
                        <!-- Password Field -->
                        <div class="space-y-1.5">
                            <label for="password" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                <i class="fas fa-lock text-primary-700"></i>
                                <span>Password</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl input-focus transition-all duration-300 font-medium text-gray-800 placeholder-gray-400 pr-12 text-sm"
                                       placeholder="Enter your password"
                                       required>
                                <button type="button" 
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                                        onclick="togglePassword()">
                                    <i class="fas fa-eye" id="password-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Forgot Password -->
                        <div class="flex items-center justify-end text-xs">
                            <a href="forgot_password.php" class="text-primary-700 hover:text-primary-800 font-medium transition-colors">
                                Forgot password?
                            </a>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit" 
                                    class="w-full gradient-bg text-white py-3 px-8 rounded-xl font-bold text-base shadow-xl btn-hover transition-all duration-300 relative overflow-hidden group">
                                <span class="relative z-10 flex items-center justify-center space-x-3">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span>Sign In</span>
                                </span>
                                <div class="absolute inset-0 bg-gradient-to-r from-primary-800 to-primary-900 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </button>
                        </div>
                        
                        <!-- Register Link -->
                        <div class="text-center pt-3 border-t border-stone-200">
                            <p class="text-gray-600 mb-3 text-sm">Don't have an account yet?</p>
                            <a href="register.php" 
                               class="inline-flex items-center space-x-2 text-primary-700 hover:text-primary-800 font-semibold transition-colors duration-300 group text-sm">
                                <span>Create new account</span>
                                <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </form>
                    
                    <!-- Divider -->
                    <div class="flex items-center my-6">
                        <div class="flex-1 h-px bg-gradient-to-r from-transparent to-gray-300"></div>
                        <span class="px-4 text-gray-500 font-medium text-xs">or</span>
                        <div class="flex-1 h-px bg-gradient-to-l from-transparent to-gray-300"></div>
                    </div>
                    
                    <!-- Admin Login -->
                    <div class="text-center">
                        <a href="admin_login.php" 
                           class="inline-flex items-center space-x-3 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold transition-all duration-300 group border border-gray-200 hover:border-gray-300 text-sm">
                            <i class="fas fa-cog text-gray-500 group-hover:text-gray-700"></i>
                            <span>Admin Portal</span>
                            <i class="fas fa-external-link-alt text-xs text-gray-400"></i>
                        </a>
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
                        <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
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

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-2xl p-8 shadow-2xl flex flex-col items-center space-y-4">
            <div class="w-12 h-12 border-4 border-primary-700 border-t-transparent rounded-full animate-spin"></div>
            <p class="text-gray-700 font-semibold">Signing you in...</p>
        </div>
    </div>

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

        // Toggle password visibility
        function togglePassword() {
            const field = document.getElementById('password');
            const eye = document.getElementById('password-eye');
            
            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            }
        }

        // Form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const overlay = document.getElementById('loadingOverlay');
            overlay.classList.remove('hidden');
            
            setTimeout(() => {
                // Form will submit naturally
            }, 500);
        });

        // Add subtle animations to form fields
        const inputs = document.querySelectorAll('input[type="text"], input[type="password"], input[type="email"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'transform 0.2s ease';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
            
            // Add typing animation
            input.addEventListener('input', function() {
                if (this.value.length > 0) {
                    this.classList.add('border-primary-700');
                } else {
                    this.classList.remove('border-primary-700');
                }
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                const focusedElement = document.activeElement;
                if (focusedElement.id === 'username') {
                    document.getElementById('password').focus();
                    e.preventDefault();
                }
            }
        });

        // Auto-focus username field on load
        window.addEventListener('load', function() {
            const usernameField = document.getElementById('username');
            if (usernameField && !usernameField.value) {
                setTimeout(() => usernameField.focus(), 500);
            }
        });

        // Add ripple effect to button
        document.querySelector('button[type="submit"]').addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('absolute', 'bg-white', 'rounded-full', 'opacity-30', 'animate-ping');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 1000);
        });
    </script>
</body>
</html>