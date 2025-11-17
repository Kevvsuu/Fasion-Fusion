<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

$message = '';
$messageType = '';
$validToken = false;
$token = '';
$resetData = null;

// Check if token is in URL
if (isset($_GET['token'])) {
    $token = trim($_GET['token']);
    
    // Verify token - FIXED: Check expiry separately
    try {
        $stmt = $pdo->prepare("SELECT pr.*, u.email, u.full_name, u.id as user_id 
                              FROM password_resets pr 
                              JOIN users u ON pr.user_id = u.id 
                              WHERE pr.token = ?");
        $stmt->execute([$token]);
        $resetData = $stmt->fetch();
        
        if ($resetData) {
            // Check if already used
            if ($resetData['used'] == 1) {
                $message = "This reset link has already been used. Please request a new password reset.";
                $messageType = 'error';
            } else {
                // Check expiry - compare as datetime strings
                $expiryDateTime = new DateTime($resetData['expiry']);
                $currentDateTime = new DateTime();
                
                if ($currentDateTime < $expiryDateTime) {
                    $validToken = true;
                } else {
                    $message = "This reset link has expired. Please request a new password reset.";
                    $messageType = 'error';
                }
            }
        } else {
            $message = "Invalid reset link. Please request a new password reset.";
            $messageType = 'error';
        }
    } catch (Exception $e) {
        $message = "An error occurred. Please try again later.";
        $messageType = 'error';
    }
} else {
    $message = "No reset token provided. Please use the link from your email.";
    $messageType = 'error';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['token'])) {
    $token = trim($_POST['token']);
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    if (empty($newPassword) || empty($confirmPassword)) {
        $message = "Please fill in all fields";
        $messageType = 'error';
        $validToken = true;
    } elseif (strlen($newPassword) < 6) {
        $message = "Password must be at least 6 characters long";
        $messageType = 'error';
        $validToken = true;
    } elseif ($newPassword !== $confirmPassword) {
        $message = "Passwords do not match";
        $messageType = 'error';
        $validToken = true;
    } else {
        try {
            // Verify token is still valid before updating
            $stmt = $pdo->prepare("SELECT pr.*, u.id as user_id 
                                  FROM password_resets pr 
                                  JOIN users u ON pr.user_id = u.id 
                                  WHERE pr.token = ?");
            $stmt->execute([$token]);
            $resetData = $stmt->fetch();
            
            if ($resetData && $resetData['used'] == 0) {
                // Check expiry again
                $expiryDateTime = new DateTime($resetData['expiry']);
                $currentDateTime = new DateTime();
                
                if ($currentDateTime < $expiryDateTime) {
                    // Start transaction for safety
                    $pdo->beginTransaction();
                    
                    // Update password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashedPassword, $resetData['user_id']]);
                    
                    // Mark token as used
                    $stmt = $pdo->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
                    $stmt->execute([$token]);
                    
                    // Commit transaction
                    $pdo->commit();
                    
                    $message = "Password successfully reset! You can now login with your new password.";
                    $messageType = 'success';
                    $validToken = false;
                    
                    // Redirect to login after 3 seconds
                    echo '<meta http-equiv="refresh" content="3;url=user_login.php">';
                } else {
                    $message = "This reset link has expired. Please request a new one.";
                    $messageType = 'error';
                    $validToken = false;
                }
            } else {
                $message = "Invalid or already used reset link. Please request a new one.";
                $messageType = 'error';
                $validToken = false;
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $message = "An error occurred while resetting your password. Please try again.";
            $messageType = 'error';
            $validToken = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Outfit Chic Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f9f5f8',
                            500: '#5b3765',
                            600: '#4d2e56',
                            700: '#3f2547',
                            800: '#311c38'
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
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        .floating-shape { position: absolute; opacity: 0.08; animation: float 10s ease-in-out infinite; }
        .pattern-dots { background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 25px 25px; }
        
        .strength-meter {
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 8px;
        }
        .strength-meter-fill {
            height: 100%;
            transition: width 0.3s ease, background-color 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body class="font-inter bg-gradient-to-br from-gray-50 to-white">
    <section class="gradient-bg min-h-screen flex items-center justify-center p-4 pattern-dots relative overflow-hidden">
        <div class="floating-shape top-16 left-12 w-24 h-24 bg-white rounded-full"></div>
        <div class="floating-shape bottom-32 right-24 w-20 h-20 bg-white rounded-lg rotate-45" style="animation-delay: 3s;"></div>
        
        <div class="w-full max-w-md mx-auto">
            <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden">
                <div class="gradient-bg px-6 py-8 text-center text-white">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full border-4 border-white/40 overflow-hidden shadow-2xl bg-white">
                        <img src="FASHION/LOGO/finallogo.png" alt="Outfit Chic Fashion" class="w-full h-full object-cover">
                    </div>
                    <h1 class="text-2xl font-bold mb-2">Reset Password</h1>
                    <p class="text-white/90 text-sm">Create a new password for your account</p>
                </div>
                
                <div class="p-8">
                    <?php if ($messageType === 'success'): ?>
                        <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-5 animate-fade-in">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-check text-white text-xl"></i>
                                </div>
                                <div class="flex-1 pt-1">
                                    <p class="text-green-900 font-bold text-base mb-1.5">
                                        Password successfully reset! You can now login with your new password.
                                    </p>
                                    <p class="text-green-700 text-sm">Redirecting to login page...</p>
                                </div>
                            </div>
                        </div>
                    <?php elseif ($message): ?>
                        <div class="mb-4 bg-red-50 border border-red-200 rounded-xl p-4 animate-fade-in">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas fa-exclamation-triangle text-white text-sm"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-red-800 text-sm font-semibold">
                                        <?php echo htmlspecialchars($message); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($validToken && $resetData): ?>
                        <div class="mb-5 bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                                <p class="text-blue-800 text-sm">
                                    Resetting password for: <strong><?php echo htmlspecialchars($resetData['email']); ?></strong>
                                </p>
                            </div>
                        </div>
                        
                        <form method="POST" action="" class="space-y-5" id="resetForm">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            
                            <div class="space-y-2">
                                <label for="new_password" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                    <i class="fas fa-lock text-primary-700"></i>
                                    <span>New Password</span>
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           id="new_password" 
                                           name="new_password" 
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 text-sm pr-12"
                                           placeholder="Enter new password (min 6 characters)"
                                           required
                                           minlength="6">
                                    <button type="button" 
                                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                                            onclick="togglePassword('new_password', 'eye1')">
                                        <i class="fas fa-eye" id="eye1"></i>
                                    </button>
                                </div>
                                <div class="strength-meter">
                                    <div class="strength-meter-fill" id="strengthMeter"></div>
                                </div>
                                <p class="text-xs text-gray-500" id="strengthText">Password strength: <span class="font-semibold">None</span></p>
                            </div>
                            
                            <div class="space-y-2">
                                <label for="confirm_password" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                    <i class="fas fa-lock text-primary-700"></i>
                                    <span>Confirm Password</span>
                                </label>
                                <div class="relative">
                                    <input type="password" 
                                           id="confirm_password" 
                                           name="confirm_password" 
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 text-sm pr-12"
                                           placeholder="Confirm new password"
                                           required
                                           minlength="6">
                                    <button type="button" 
                                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                                            onclick="togglePassword('confirm_password', 'eye2')">
                                        <i class="fas fa-eye" id="eye2"></i>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500" id="matchText"></p>
                            </div>
                            
                            <div class="pt-3">
                                <button type="submit" 
                                        id="submitBtn"
                                        class="w-full gradient-bg text-white py-3.5 px-8 rounded-xl font-bold text-base shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span class="flex items-center justify-center space-x-3">
                                        <i class="fas fa-key"></i>
                                        <span>Reset Password</span>
                                    </span>
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-8 space-y-5">
                            <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-times-circle text-red-500 text-4xl"></i>
                            </div>
                            <div>
                                <h3 class="text-gray-800 font-bold text-lg mb-1">This reset link is no longer valid.</h3>
                                <p class="text-gray-600 text-sm">The link may have expired or already been used.</p>
                            </div>
                            <a href="forgot_password.php" class="inline-flex items-center space-x-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <i class="fas fa-redo"></i>
                                <span>Request New Reset Link</span>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-6 text-center border-t border-gray-200 pt-6">
                        <a href="user_login.php" class="inline-flex items-center space-x-2 text-primary-700 hover:text-primary-800 font-semibold transition-colors text-sm">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back to Login</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function togglePassword(fieldId, eyeId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(eyeId);
            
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

        // Password strength checker
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');
        const strengthMeter = document.getElementById('strengthMeter');
        const strengthText = document.getElementById('strengthText');
        const matchText = document.getElementById('matchText');
        const submitBtn = document.getElementById('submitBtn');

        if (newPassword) {
            newPassword.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let strengthLabel = 'None';
                let color = '#e5e7eb';
                
                if (password.length >= 6) strength += 25;
                if (password.length >= 10) strength += 25;
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
                if (/\d/.test(password)) strength += 12.5;
                if (/[^a-zA-Z0-9]/.test(password)) strength += 12.5;
                
                if (strength <= 25) {
                    strengthLabel = 'Weak';
                    color = '#ef4444';
                } else if (strength <= 50) {
                    strengthLabel = 'Fair';
                    color = '#f59e0b';
                } else if (strength <= 75) {
                    strengthLabel = 'Good';
                    color = '#3b82f6';
                } else {
                    strengthLabel = 'Strong';
                    color = '#10b981';
                }
                
                strengthMeter.style.width = strength + '%';
                strengthMeter.style.backgroundColor = color;
                strengthText.innerHTML = `Password strength: <span class="font-semibold">${strengthLabel}</span>`;
                
                checkPasswordMatch();
            });
        }

        if (confirmPassword) {
            confirmPassword.addEventListener('input', checkPasswordMatch);
        }

        function checkPasswordMatch() {
            if (confirmPassword && confirmPassword.value.length > 0) {
                if (newPassword.value === confirmPassword.value) {
                    matchText.innerHTML = '<i class="fas fa-check-circle text-green-500"></i> <span class="text-green-600 font-medium">Passwords match</span>';
                    confirmPassword.classList.remove('border-red-300');
                    confirmPassword.classList.add('border-green-300');
                } else {
                    matchText.innerHTML = '<i class="fas fa-times-circle text-red-500"></i> <span class="text-red-600 font-medium">Passwords do not match</span>';
                    confirmPassword.classList.remove('border-green-300');
                    confirmPassword.classList.add('border-red-300');
                }
            } else {
                matchText.innerHTML = '';
                confirmPassword.classList.remove('border-red-300', 'border-green-300');
            }
        }

        // Form validation
        const form = document.getElementById('resetForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const newPass = newPassword.value;
                const confirmPass = confirmPassword.value;
                
                if (newPass.length < 6) {
                    e.preventDefault();
                    alert('Password must be at least 6 characters long!');
                    return false;
                }
                
                if (newPass !== confirmPass) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }
                
                // Disable submit button to prevent double submission
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="flex items-center justify-center space-x-3"><i class="fas fa-spinner fa-spin"></i><span>Resetting...</span></span>';
            });
        }
    </script>
</body>
</html>