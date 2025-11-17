<?php
// Check if session is already active before starting
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// Try to load PHPMailer - adjust path based on your installation
$phpmailerLoaded = false;

// Option 1: PHPMailer installed via Composer
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    $phpmailerLoaded = true;
}
// Option 2: PHPMailer in PHPMailer/src/ folder
elseif (file_exists(__DIR__ . '/PHPMailer/src/PHPMailer.php')) {
    require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
    require_once __DIR__ . '/PHPMailer/src/SMTP.php';
    require_once __DIR__ . '/PHPMailer/src/Exception.php';
    $phpmailerLoaded = true;
}
// Option 3: Old PHPMailer structure
elseif (file_exists(__DIR__ . '/PHPMailer/class.phpmailer.php')) {
    require_once __DIR__ . '/PHPMailer/class.phpmailer.php';
    require_once __DIR__ . '/PHPMailer/class.smtp.php';
    $phpmailerLoaded = true;
}
// Option 4: PHPMailer in root with src
elseif (file_exists(__DIR__ . '/src/PHPMailer.php')) {
    require_once __DIR__ . '/src/PHPMailer.php';
    require_once __DIR__ . '/src/SMTP.php';
    require_once __DIR__ . '/src/Exception.php';
    $phpmailerLoaded = true;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $message = "Please enter your email address";
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address";
        $messageType = 'error';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id, username, full_name FROM users WHERE email = ? AND role = 'user'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database
            try {
                $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expiry) VALUES (?, ?, ?) 
                                       ON DUPLICATE KEY UPDATE token = ?, expiry = ?, used = 0");
                $stmt->execute([$user['id'], $token, $expiry, $token, $expiry]);
            } catch (PDOException $e) {
                $message = "Database error. Please try again later.";
                $messageType = 'error';
            }
            
            if (!$phpmailerLoaded) {
                // PHPMailer not found - show token directly (for testing)
                $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;
                $message = "PHPMailer not configured. For testing, use this link: <a href='$resetLink' class='underline'>Reset Password</a>";
                $messageType = 'error';
            } else {
                // Send email with PHPMailer
                $mail = new PHPMailer(true);
                
                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'lakbaygabayph@gmail.com'; // Replace with your Gmail
                    $mail->Password = 'ujpp cmfq jfgk drda'; // Replace with your Gmail app password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    
                    // Recipients
                    $mail->setFrom('lakbaygabayph@gmail.com', 'Outfit Chic Fashion');
                    $mail->addAddress($email, $user['full_name']);
                    
                    // Content
                    $mail->isHTML(true);
                    $mail->Subject = 'Password Reset Request - Outfit Chic Fashion';
                    
                    $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;
                    
                    $mail->Body = "
                        <html>
                        <head>
                            <style>
                                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                                .header { background: linear-gradient(135deg, #5B3765 0%, #9E6899 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                                .button { display: inline-block; padding: 15px 30px; background: #5B3765; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                                .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
                            </style>
                        </head>
                        <body>
                            <div class='container'>
                                <div class='header'>
                                    <h1>Password Reset Request</h1>
                                </div>
                                <div class='content'>
                                    <p>Hello {$user['full_name']},</p>
                                    <p>We received a request to reset your password for your Outfit Chic Fashion account.</p>
                                    <p>Click the button below to reset your password:</p>
                                    <p style='text-align: center;'>
                                        <a href='{$resetLink}' class='button'>Reset Password</a>
                                    </p>
                                    <p>Or copy and paste this link into your browser:</p>
                                    <p style='word-break: break-all; color: #5B3765;'>{$resetLink}</p>
                                    <p><strong>This link will expire in 1 hour.</strong></p>
                                    <p>If you didn't request a password reset, please ignore this email or contact support if you have concerns.</p>
                                    <div class='footer'>
                                        <p>&copy; 2025 Outfit Chic Fashion. All rights reserved.</p>
                                    </div>
                                </div>
                            </div>
                        </body>
                        </html>
                    ";
                    
                    $mail->AltBody = "Hello {$user['full_name']},\n\nWe received a request to reset your password.\n\nPlease visit this link to reset your password:\n{$resetLink}\n\nThis link will expire in 1 hour.\n\nIf you didn't request this, please ignore this email.";
                    
                    $mail->send();
                    $message = "Password reset instructions have been sent to your email address.";
                    $messageType = 'success';
                } catch (Exception $e) {
                    // Show reset link for testing if email fails
                    $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;
                    $message = "Email sending failed. For testing, use this link: <a href='$resetLink' class='underline text-blue-600'>Reset Password</a>";
                    $messageType = 'error';
                }
            }
        } else {
            // Don't reveal if email exists or not for security
            $message = "If an account exists with this email, password reset instructions will be sent.";
            $messageType = 'success';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Outfit Chic Fashion</title>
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
    </style>
</head>
<body class="font-inter bg-gradient-to-br from-gray-50 to-white">
    <section class="gradient-bg min-h-screen flex items-center justify-center p-4 pattern-dots relative overflow-hidden">
        <div class="floating-shape top-16 left-12 w-24 h-24 bg-white rounded-full"></div>
        <div class="floating-shape bottom-32 right-24 w-20 h-20 bg-white rounded-lg rotate-45" style="animation-delay: 3s;"></div>
        
        <div class="w-full max-w-md mx-auto">
            <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden">
                <div class="gradient-bg px-6 py-8 text-center text-white">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full border-4 border-white/40 overflow-hidden shadow-2xl">
                        <img src="FASHION/LOGO/finallogo.png" alt="Outfit Chic Fashion" class="w-full h-full object-cover">
                    </div>
                    <h1 class="text-2xl font-bold mb-2">Forgot Password?</h1>
                    <p class="text-white/90 text-sm">No worries, we'll send you reset instructions</p>
                </div>
                
                <div class="p-6">
                    <?php if (!$phpmailerLoaded && empty($message)): ?>
                        <div class="mb-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-7 h-7 bg-yellow-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-white text-xs"></i>
                                </div>
                                <p class="text-yellow-800 text-sm">PHPMailer not configured. Reset links will be shown directly.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($message): ?>
                        <div class="mb-4 <?php echo $messageType === 'success' ? 'bg-green-50 border-green-500' : 'bg-red-50 border-red-500'; ?> border-l-4 rounded-lg p-3">
                            <div class="flex items-start space-x-3">
                                <div class="w-7 h-7 <?php echo $messageType === 'success' ? 'bg-green-500' : 'bg-red-500'; ?> rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas <?php echo $messageType === 'success' ? 'fa-check' : 'fa-exclamation-triangle'; ?> text-white text-xs"></i>
                                </div>
                                <p class="<?php echo $messageType === 'success' ? 'text-green-800' : 'text-red-800'; ?> text-sm flex-1"><?php echo $message; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="space-y-4">
                        <div class="space-y-1.5">
                            <label for="email" class="flex items-center space-x-2 text-gray-700 font-semibold text-sm">
                                <i class="fas fa-envelope text-primary-700"></i>
                                <span>Email Address</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   class="w-full px-4 py-3 border-2 border-stone-200 rounded-xl focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all duration-300 text-sm"
                                   placeholder="Enter your registered email"
                                   required>
                        </div>
                        
                        <div class="pt-2">
                            <button type="submit" 
                                    class="w-full gradient-bg text-white py-3 px-8 rounded-xl font-bold text-base shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                                <span class="flex items-center justify-center space-x-3">
                                    <i class="fas fa-paper-plane"></i>
                                    <span>Send Reset Link</span>
                                </span>
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-6 text-center space-y-3">
                        <a href="user_login.php" class="inline-flex items-center space-x-2 text-primary-700 hover:text-primary-800 font-semibold transition-colors text-sm">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back to Login</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>