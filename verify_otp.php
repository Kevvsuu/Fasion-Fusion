<?php
session_start();
require_once 'config.php';

// Include PHPMailer files using the correct path structure
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Check if user has a pending OTP verification
if (!isset($_SESSION['otp_user_id']) || !isset($_SESSION['otp_email'])) {
    header('Location: register.php');
    exit();
}

$error = '';
$success = '';
$user_id = $_SESSION['otp_user_id'];
$email = $_SESSION['otp_email'];

// Handle OTP verification
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify_otp'])) {
    $entered_otp = trim($_POST['otp']);
    
    if (empty($entered_otp)) {
        $error = "Please enter the OTP code";
    } else {
        // Fetch user's OTP and expiry
        $stmt = $pdo->prepare("SELECT otp_code, otp_expiry, is_verified FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            $error = "User not found";
        } elseif ($user['is_verified'] == 1) {
            $success = "Account already verified! Redirecting to login...";
            unset($_SESSION['otp_user_id']);
            unset($_SESSION['otp_email']);
            header('refresh:2;url=user_login.php');
        } elseif (strtotime($user['otp_expiry']) < time()) {
            $error = "OTP has expired. Please request a new one.";
        } elseif ($user['otp_code'] != $entered_otp) {
            $error = "Invalid OTP code. Please try again.";
        } else {
            // OTP is valid, verify the account
            $stmt = $pdo->prepare("UPDATE users SET is_verified = 1, otp_code = NULL, otp_expiry = NULL WHERE id = ?");
            $stmt->execute([$user_id]);
            
            $success = "Account verified successfully! Redirecting to login...";
            unset($_SESSION['otp_user_id']);
            unset($_SESSION['otp_email']);
            header('refresh:2;url=user_login.php');
        }
    }
}

// Handle resend OTP
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['resend_otp'])) {
    // Generate new OTP
    $new_otp = sprintf("%06d", mt_rand(1, 999999));
    $new_otp_expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));
    
    // Update database
    $stmt = $pdo->prepare("UPDATE users SET otp_code = ?, otp_expiry = ? WHERE id = ?");
    $stmt->execute([$new_otp, $new_otp_expiry, $user_id]);
    
    // Send new OTP email
    $stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $full_name = $user['full_name'];
    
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
        $mail->Subject = 'New Verification Code - Outfit Chic Fashion';
        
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
                    <h1>New Verification Code</h1>
                </div>
                <div class='content'>
                    <h2>Hello {$full_name},</h2>
                    <p>You requested a new verification code. Here is your new OTP:</p>
                    
                    <div class='otp-box'>
                        <p style='margin: 0; font-size: 14px; color: #666;'>Your New Verification Code:</p>
                        <div class='otp-code'>{$new_otp}</div>
                        <p style='margin: 10px 0 0 0; font-size: 12px; color: #999;'>Valid for 15 minutes</p>
                    </div>
                    
                    <p>Enter this code on the verification page to activate your account.</p>
                    
                    <div class='footer'>
                        <p>&copy; 2025 Outfit Chic Fashion. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->send();
        $success = "A new OTP has been sent to your email!";
        
    } catch (Exception $e) {
        $error = "Failed to resend OTP. Error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - Outfit Chic Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        .pattern-dots { background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 25px 25px; }
        
        .otp-input {
            width: 50px;
            height: 60px;
            font-size: 24px;
            text-align: center;
            border: 2px solid #d6a8c4;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .otp-input:focus {
            border-color: #9e6899;
            box-shadow: 0 0 0 3px rgba(158, 104, 153, 0.2);
            outline: none;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="font-inter bg-gradient-to-br from-gray-50 to-white">
    <section class="gradient-bg min-h-screen flex items-center justify-center p-4 pattern-dots relative overflow-hidden">
        <div class="w-full max-w-md mx-auto">
            <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden">
                <!-- Header -->
                <div class="gradient-bg px-8 py-8 text-center text-white">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-white/20 flex items-center justify-center">
                        <i class="fas fa-envelope-open-text text-4xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold mb-2">Verify Your Email</h1>
                    <p class="text-white/90 text-sm">We've sent a 6-digit code to</p>
                    <p class="text-white font-semibold"><?php echo htmlspecialchars($email); ?></p>
                </div>
                
                <!-- Form Section -->
                <div class="p-8">
                    <?php if ($error): ?>
                        <div class="mb-5 bg-red-50 border-l-4 border-red-500 rounded-lg p-4 animate-pulse">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                                <p class="text-red-800"><?php echo htmlspecialchars($error); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="mb-5 bg-green-50 border-l-4 border-green-500 rounded-lg p-4 animate-pulse">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-green-500"></i>
                                <p class="text-green-800"><?php echo htmlspecialchars($success); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- OTP Input Form -->
                    <form method="POST" action="" id="otpForm">
                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-4 text-center">Enter Verification Code</label>
                            <div class="flex justify-center gap-3" id="otp-inputs">
                                <input type="text" maxlength="1" class="otp-input" data-index="0" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-input" data-index="1" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-input" data-index="2" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-input" data-index="3" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-input" data-index="4" autocomplete="off">
                                <input type="text" maxlength="1" class="otp-input" data-index="5" autocomplete="off">
                            </div>
                            <input type="hidden" name="otp" id="otp-hidden">
                        </div>
                        
                        <!-- Verify Button -->
                        <button type="submit" name="verify_otp" 
                                class="w-full gradient-bg text-white py-3.5 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                            <i class="fas fa-check-circle mr-2"></i>
                            Verify Account
                        </button>
                    </form>
                    
                    <!-- Resend OTP -->
                    <div class="mt-6 text-center">
                        <p class="text-gray-600 mb-3 text-sm">Didn't receive the code?</p>
                        <form method="POST" action="" class="inline">
                            <button type="submit" name="resend_otp" 
                                    class="text-primary-700 hover:text-primary-800 font-semibold text-sm transition-colors duration-300">
                                <i class="fas fa-redo mr-1"></i>
                                Resend OTP
                            </button>
                        </form>
                    </div>
                    
                    <!-- Timer -->
                    <div class="mt-4 text-center">
                        <p class="text-gray-500 text-xs flex items-center justify-center space-x-2">
                            <i class="fas fa-clock pulse-animation"></i>
                            <span>Code expires in <span id="timer" class="font-semibold text-primary-700">15:00</span></span>
                        </p>
                    </div>
                    
                    <!-- Back to Register -->
                    <div class="mt-6 text-center pt-4 border-t border-gray-200">
                        <a href="register.php" class="text-gray-600 hover:text-primary-700 text-sm transition-colors">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Back to Registration
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // OTP Input Handler
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpHidden = document.getElementById('otp-hidden');
        const otpForm = document.getElementById('otpForm');
        
        // Store timer start time in sessionStorage
        const TIMER_KEY = 'otp_timer_start';
        const OTP_DURATION = 15 * 60; // 15 minutes in seconds
        
        otpInputs.forEach((input, index) => {
            // Auto-focus first input
            if (index === 0) {
                input.focus();
            }
            
            // Handle input
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                
                // Only allow numbers
                if (!/^\d*$/.test(value)) {
                    e.target.value = '';
                    return;
                }
                
                // Move to next input
                if (value && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                
                // Update hidden field
                updateOTPValue();
            });
            
            // Handle backspace
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
            
            // Handle paste - only on first input to avoid multiple triggers
            if (index === 0) {
                input.addEventListener('paste', (e) => {
                    e.preventDefault();
                    const pastedData = e.clipboardData.getData('text').trim().slice(0, 6);
                    
                    // Only allow 6 digits
                    if (!/^\d{6}$/.test(pastedData)) {
                        alert('Please paste a valid 6-digit code');
                        return;
                    }
                    
                    // Fill in all inputs
                    pastedData.split('').forEach((char, i) => {
                        if (otpInputs[i]) {
                            otpInputs[i].value = char;
                        }
                    });
                    
                    // Update hidden field and focus last input
                    updateOTPValue();
                    otpInputs[5].focus();
                    
                    // Don't auto-submit on paste, let user verify the code
                });
            }
        });
        
        function updateOTPValue() {
            const otp = Array.from(otpInputs).map(input => input.value).join('');
            otpHidden.value = otp;
        }
        
        // Initialize timer
        function initializeTimer() {
            const timerElement = document.getElementById('timer');
            let startTime = sessionStorage.getItem(TIMER_KEY);
            
            // If no start time exists, create one
            if (!startTime) {
                startTime = Date.now();
                sessionStorage.setItem(TIMER_KEY, startTime);
            } else {
                startTime = parseInt(startTime);
            }
            
            function updateTimer() {
                const elapsed = Math.floor((Date.now() - startTime) / 1000);
                const timeLeft = Math.max(0, OTP_DURATION - elapsed);
                
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                
                timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                
                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    timerElement.textContent = 'EXPIRED';
                    timerElement.classList.add('text-red-500');
                    
                    // Disable OTP inputs
                    otpInputs.forEach(input => input.disabled = true);
                    
                    // Clear session storage
                    sessionStorage.removeItem(TIMER_KEY);
                    
                    alert('OTP has expired. Please request a new one.');
                }
            }
            
            // Update immediately
            updateTimer();
            
            // Then update every second
            const countdown = setInterval(updateTimer, 1000);
        }
        
        // Start timer
        initializeTimer();
        
        // Clear timer when resending OTP
        const resendBtn = document.querySelector('button[name="resend_otp"]');
        if (resendBtn) {
            resendBtn.addEventListener('click', () => {
                sessionStorage.removeItem(TIMER_KEY);
            });
        }
        
        // Prevent form submission if OTP is incomplete
        otpForm.addEventListener('submit', (e) => {
            const otp = otpHidden.value;
            if (otp.length !== 6) {
                e.preventDefault();
                alert('Please enter the complete 6-digit code');
                otpInputs[0].focus();
            }
        });
    </script>
</body>
</html>