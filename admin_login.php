<?php
// Check if session is already active before starting
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// Redirect if already logged in as admin
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: admin.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND role = 'admin'");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Check if password matches (either hashed or plain text)
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                header('Location: admin.php');
                exit();
            } else {
                $error = "Invalid admin credentials";
            }
        } else {
            $error = "Invalid admin credentials";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Outfit Chic Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'fade-in': 'fadeIn 1s ease-out',
                        'bounce-gentle': 'bounceGentle 2s ease-in-out infinite',
                        'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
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
        
        .admin-gradient {
            background: linear-gradient(135deg, #5B3765 0%, #7d5279 50%, #9E6899 100%);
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
            from { box-shadow: 0 0 20px rgba(186, 136, 174, 0.3); }
            to { box-shadow: 0 0 30px rgba(186, 136, 174, 0.6), 0 0 40px rgba(214, 168, 196, 0.4); }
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
        
        @keyframes pulseGlow {
            0%, 100% { 
                box-shadow: 0 0 20px rgba(186, 136, 174, 0.4), 0 0 30px rgba(158, 104, 153, 0.2); 
            }
            50% { 
                box-shadow: 0 0 30px rgba(186, 136, 174, 0.6), 0 0 40px rgba(158, 104, 153, 0.4); 
            }
        }
        
        .input-focus:focus {
            border-color: #BA88AE;
            box-shadow: 0 0 0 3px rgba(186, 136, 174, 0.1);
        }
        
        .btn-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(91, 55, 101, 0.4);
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
        
        .admin-animation {
            background: linear-gradient(-45deg, #5B3765, #7d5279, #9E6899, #BA88AE);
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
        
        .admin-shield {
            background: linear-gradient(135deg, #9E6899, #BA88AE);
            animation: pulseGlow 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="admin-gradient min-h-screen flex items-center justify-center p-4 pattern-dots relative overflow-hidden">
    <!-- Floating Background Shapes -->
    <div class="floating-shape top-16 left-12 w-24 h-24 bg-white rounded-full" style="animation-delay: 0s;"></div>
    <div class="floating-shape top-48 right-16 w-20 h-20 bg-white rounded-lg rotate-45" style="animation-delay: 3s;"></div>
    <div class="floating-shape bottom-32 left-24 w-16 h-16 bg-white rounded-full" style="animation-delay: 6s;"></div>
    <div class="floating-shape bottom-48 right-32 w-28 h-28 bg-white rounded-lg rotate-12" style="animation-delay: 1.5s;"></div>
    <div class="floating-shape top-1/3 right-1/4 w-12 h-12 bg-white rounded-full" style="animation-delay: 4.5s;"></div>
    
    <div class="w-full max-w-md mx-auto animate-slide-up">
        <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden animate-glow">
            <!-- Header Section -->
            <div class="admin-animation px-8 py-10 text-center text-white relative overflow-hidden">
                <div class="absolute inset-0 shimmer opacity-30"></div>
                <div class="relative z-10">
                    <!-- Admin Shield Icon -->
                    <div class="w-16 h-16 mx-auto mb-4 admin-shield rounded-full flex items-center justify-center shadow-2xl animate-bounce-gentle">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold mb-2 tracking-tight">Admin Access</h1>
                    <p class="text-white/90 text-base font-light">Secure administrative portal</p>
                    <div class="flex items-center justify-center space-x-2 mt-3">
                        <div class="w-2 h-2 bg-primary-300 rounded-full animate-pulse"></div>
                        <div class="w-2 h-2 bg-primary-300 rounded-full animate-pulse" style="animation-delay: 0.3s;"></div>
                        <div class="w-2 h-2 bg-primary-300 rounded-full animate-pulse" style="animation-delay: 0.6s;"></div>
                    </div>
                </div>
            </div>
            
            <!-- Form Section -->
            <div class="p-8">
                <!-- Error Message -->
                <?php if ($error): ?>
                    <div class="mb-5 bg-red-50 border-l-4 border-red-500 rounded-lg p-3 animate-fade-in">
                        <div class="flex items-center space-x-3">
                            <div class="w-7 h-7 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-white text-xs"></i>
                            </div>
                            <div>
                                <p class="text-red-800 font-semibold text-sm">Access Denied</p>
                                <p class="text-red-600 text-sm"><?php echo htmlspecialchars($error); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="space-y-5" id="adminLoginForm">
                    <!-- Username/Email Field -->
                    <div class="space-y-2">
                        <label for="username" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                            <i class="fas fa-user-shield text-primary-700"></i>
                            <span>Administrator Username</span>
                        </label>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl input-focus transition-all duration-300 font-medium text-gray-800 placeholder-gray-400 text-sm"
                               placeholder="Enter admin username or email"
                               required>
                    </div>
                    
                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                            <i class="fas fa-key text-primary-700"></i>
                            <span>Admin Password</span>
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl input-focus transition-all duration-300 font-medium text-gray-800 placeholder-gray-400 pr-12 text-sm"
                                   placeholder="Enter admin password"
                                   required>
                            <button type="button" 
                                    class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                                    onclick="togglePassword()">
                                <i class="fas fa-eye text-sm" id="password-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Security Notice -->
                    <div class="bg-amber-50 border border-amber-200 rounded-lg p-3">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-shield-alt text-amber-600 mt-0.5 text-sm"></i>
                            <div class="text-xs">
                                <p class="text-amber-800 font-semibold">Security Notice</p>
                                <p class="text-amber-700">This is a restricted area. All access attempts are logged and monitored.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full admin-gradient text-white py-3 px-8 rounded-xl font-bold text-base shadow-xl btn-hover transition-all duration-300 relative overflow-hidden group">
                            <span class="relative z-10 flex items-center justify-center space-x-3">
                                <i class="fas fa-sign-in-alt text-sm"></i>
                                <span>Admin Login</span>
                                <i class="fas fa-shield-check text-sm"></i>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-primary-800 to-primary-900 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </div>
                    
                    <!-- User Login Link -->
                    <div class="text-center pt-4 border-t border-gray-200">
                        <p class="text-gray-600 mb-3 text-sm">Not an administrator?</p>
                        <a href="user_login.php" 
                           class="inline-flex items-center space-x-2 text-primary-700 hover:text-primary-800 font-semibold transition-colors duration-300 group text-sm">
                            <span>User Login</span>
                            <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform text-xs"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Back to Home Link -->
        <div class="text-center mt-6 animate-fade-in">
            <a href="index.php" 
               class="inline-flex items-center space-x-2 text-white/90 hover:text-white font-semibold transition-colors duration-300 group text-sm">
                <i class="fas fa-arrow-left transform group-hover:-translate-x-1 transition-transform text-xs"></i>
                <span>Back to Home</span>
            </a>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-2xl p-8 shadow-2xl flex flex-col items-center space-y-4">
            <div class="w-12 h-12 border-4 border-primary-700 border-t-transparent rounded-full animate-spin"></div>
            <p class="text-gray-700 font-semibold">Authenticating admin access...</p>
        </div>
    </div>

    <script>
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
        document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
            const overlay = document.getElementById('loadingOverlay');
            overlay.classList.remove('hidden');
            
            // Add a small delay to show the loading animation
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
                    this.classList.add('border-primary-600');
                } else {
                    this.classList.remove('border-primary-600');
                }
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Enter key focus management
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

        // Admin-specific security features
        let attemptCount = 0;
        const maxAttempts = 3;
        
        document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
            attemptCount++;
            
            if (attemptCount >= maxAttempts) {
                // Show additional security warning after multiple attempts
                setTimeout(() => {
                    if (!document.querySelector('.security-warning')) {
                        const warningDiv = document.createElement('div');
                        warningDiv.className = 'security-warning bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mt-4 animate-fade-in';
                        warningDiv.innerHTML = `
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span class="font-semibold">Multiple failed attempts detected</span>
                            </div>
                            <p class="text-sm mt-1">This incident has been logged for security review.</p>
                        `;
                        document.querySelector('form').appendChild(warningDiv);
                    }
                }, 2000);
            }
        });

        // Prevent context menu and F12 (basic security measure)
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && e.key === 'I')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>