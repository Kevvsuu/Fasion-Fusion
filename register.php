<?php
session_start();
require_once 'config.php';

// Include PHPMailer files using the correct path structure
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($email) || empty($full_name) || empty($password)) {
        $error = "All fields are required";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            $error = "Username or email already exists";
        } else {
            // Generate 6-digit OTP
            $otp = sprintf("%06d", mt_rand(1, 999999));
            $otp_expiry = date('Y-m-d H:i:s', strtotime('+15 minutes')); // OTP valid for 15 minutes
            
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                // Insert user with is_verified = 0 and OTP
                $stmt = $pdo->prepare("INSERT INTO users (username, email, full_name, password, role, is_verified, otp_code, otp_expiry, created_at) VALUES (?, ?, ?, ?, 'user', 0, ?, ?, NOW())");
                $stmt->execute([$username, $email, $full_name, $hashed_password, $otp, $otp_expiry]);
                
                $user_id = $pdo->lastInsertId();
                
                // Send OTP email using PHPMailer
                $mail = new PHPMailer(true);
                
                try {
                    // SMTP Configuration
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'lakbaygabayph@gmail.com';
                    $mail->Password = 'ujpp cmfq jfgk drda';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    
                    // Email settings
                    $mail->setFrom('lakbaygabayph@gmail.com', 'Outfit Chic Fashion');
                    $mail->addAddress($email, $full_name);
                    $mail->isHTML(true);
                    $mail->Subject = 'Verify Your Account - Outfit Chic Fashion';
                    
                    // Email body
                    $mail->Body = "
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                            .header { background: linear-gradient(135deg, #5B3765 0%, #9E6899 50%, #D6A8C4 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                            .otp-box { background: white; border: 2px dashed #9E6899; padding: 20px; text-align: center; margin: 20px 0; border-radius: 10px; }
                            .otp-code { font-size: 32px; font-weight: bold; color: #5B3765; letter-spacing: 5px; }
                            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <div class='header'>
                                <h1>Welcome to Outfit Chic Fashion!</h1>
                            </div>
                            <div class='content'>
                                <h2>Hello {$full_name},</h2>
                                <p>Thank you for registering with us! To complete your registration, please verify your email address using the OTP code below:</p>
                                
                                <div class='otp-box'>
                                    <p style='margin: 0; font-size: 14px; color: #666;'>Your Verification Code:</p>
                                    <div class='otp-code'>{$otp}</div>
                                    <p style='margin: 10px 0 0 0; font-size: 12px; color: #999;'>Valid for 15 minutes</p>
                                </div>
                                
                                <p>Enter this code on the verification page to activate your account.</p>
                                <p><strong>Note:</strong> If you didn't create an account with us, please ignore this email.</p>
                                
                                <div class='footer'>
                                    <p>&copy; 2025 Outfit Chic Fashion. All Rights Reserved.</p>
                                </div>
                            </div>
                        </div>
                    </body>
                    </html>
                    ";
                    
                    $mail->send();
                    
                    // Store user ID in session for OTP verification
                    $_SESSION['otp_user_id'] = $user_id;
                    $_SESSION['otp_email'] = $email;
                    
                    // Redirect to OTP verification page
                    header('Location: verify_otp.php');
                    exit();
                    
                } catch (Exception $e) {
                    $error = "Registration successful but failed to send verification email. Error: {$mail->ErrorInfo}";
                }
                
            } catch (PDOException $e) {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Outfit Chic Fashion</title>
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
                        }
                    },
                    fontFamily: {
                        'playfair': ['Playfair Display', 'serif'],
                        'inter': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #5B3765 0%, #9E6899 50%, #D6A8C4 100%); }
        .glass-effect { backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.95); border: 1px solid rgba(255, 255, 255, 0.2); }
        .input-focus:focus { border-color: #BA88AE; box-shadow: 0 0 0 3px rgba(186, 136, 174, 0.1); }
        .btn-hover:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(158, 104, 153, 0.4); }
        .pattern-dots { background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 25px 25px; }
        .password-strength { height: 4px; border-radius: 2px; transition: all 0.3s ease; }
        .strength-weak { background: linear-gradient(to right, #ef4444, #f97316); }
        .strength-medium { background: linear-gradient(to right, #f97316, #eab308); }
        .strength-strong { background: linear-gradient(to right, #eab308, #22c55e); }
    </style>
</head>
<body class="font-inter bg-gradient-to-br from-gray-50 to-white">
    <nav class="fixed top-0 w-full z-50 glass-effect">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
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
                    
                    <a href="user_login.php" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-full font-medium transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                        Sign In
                    </a>
                </div>

                <button class="lg:hidden text-gray-700 hover:text-primary-600 transition-colors" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div class="lg:hidden mt-4 hidden" id="mobile-menu">
                <div class="bg-white rounded-xl shadow-lg p-6 space-y-4">
                    <a href="index.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Home</a>
                    <a href="about.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">About</a>
                    <a href="contact.php" class="block text-gray-700 hover:text-primary-600 font-medium py-2">Contact</a>
                    <div class="border-t pt-4 space-y-3">
                        <a href="user_login.php" class="block text-center bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-full font-medium transition-colors">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
       
    <section class="gradient-bg min-h-screen flex items-center justify-center p-4 pattern-dots relative overflow-hidden pt-24 pb-8">
        <div class="w-full max-w-4xl mx-auto">
            <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden">
                <div class="gradient-bg px-8 py-8 text-center text-white">
                    <h1 class="text-3xl font-bold mb-2">Join Outfit Chic Fashion</h1>
                    <p class="text-white/90">Create your account to start your style journey</p>
                </div>
                
                <div class="p-6 lg:p-10">
                    <?php if ($error): ?>
                        <div class="mb-5 bg-red-50 border-l-4 border-red-500 rounded-lg p-4">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                                <p class="text-red-800"><?php echo htmlspecialchars($error); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="space-y-5" id="registrationForm">
                        <div class="grid md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="full_name" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                    <i class="fas fa-user text-primary-700"></i>
                                    <span>Full Name</span>
                                </label>
                                <input type="text" id="full_name" name="full_name" 
                                       value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                                       class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl input-focus transition-all"
                                       placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="space-y-2">
                                <label for="username" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                    <i class="fas fa-at text-primary-700"></i>
                                    <span>Username</span>
                                </label>
                                <input type="text" id="username" name="username"
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                       class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl input-focus transition-all"
                                       placeholder="Choose a username" required>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <label for="email" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                <i class="fas fa-envelope text-primary-700"></i>
                                <span>Email Address</span>
                            </label>
                            <input type="email" id="email" name="email"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                   class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl input-focus transition-all"
                                   placeholder="Enter your email address" required>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="password" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                    <i class="fas fa-lock text-primary-700"></i>
                                    <span>Password</span>
                                </label>
                                <div class="relative">
                                    <input type="password" id="password" name="password" minlength="6"
                                           class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl input-focus transition-all pr-12"
                                           placeholder="Create a password" required>
                                    <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400"
                                            onclick="togglePassword('password')">
                                        <i class="fas fa-eye" id="password-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength w-full h-1 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full w-0 transition-all" id="password-strength-bar"></div>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <label for="confirm_password" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                    <i class="fas fa-lock text-primary-700"></i>
                                    <span>Confirm Password</span>
                                </label>
                                <div class="relative">
                                    <input type="password" id="confirm_password" name="confirm_password" minlength="6"
                                           class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl input-focus transition-all pr-12"
                                           placeholder="Confirm your password" required>
                                    <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400"
                                            onclick="togglePassword('confirm_password')">
                                        <i class="fas fa-eye" id="confirm_password-eye"></i>
                                    </button>
                                </div>
                                <div class="text-xs flex items-center space-x-2" id="password-match">
                                    <i class="fas fa-circle-notch text-gray-400"></i>
                                    <span class="text-gray-500">Passwords must match</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="pt-4">
                            <button type="submit" class="w-full gradient-bg text-white py-3.5 px-8 rounded-xl font-bold shadow-xl btn-hover transition-all">
                                <span class="flex items-center justify-center space-x-3">
                                    <i class="fas fa-user-plus"></i>
                                    <span>Create Your Account</span>
                                </span>
                            </button>
                        </div>
                        
                        <div class="text-center pt-4 border-t border-stone-200">
                            <p class="text-gray-600 mb-3 text-sm">Already have an account?</p>
                            <a href="user_login.php" class="inline-flex items-center space-x-2 text-primary-700 hover:text-primary-800 font-semibold">
                                <span>Login here</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');
            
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

        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength-bar');
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            const widthPercent = (strength / 5) * 100;
            strengthBar.style.width = widthPercent + '%';
            
            strengthBar.className = 'h-full transition-all ';
            if (strength <= 2) strengthBar.className += 'strength-weak';
            else if (strength <= 3) strengthBar.className += 'strength-medium';
            else strengthBar.className += 'strength-strong';
        });

        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchIndicator = document.getElementById('password-match');
            
            if (confirmPassword.length > 0) {
                if (password !== confirmPassword) {
                    matchIndicator.innerHTML = '<i class="fas fa-times-circle text-red-500"></i><span class="text-red-600">Passwords do not match</span>';
                    this.setCustomValidity('Passwords do not match');
                } else {
                    matchIndicator.innerHTML = '<i class="fas fa-check-circle text-green-500"></i><span class="text-green-600">Passwords match!</span>';
                    this.setCustomValidity('');
                }
            }
        });
    </script>
</body>
</html>