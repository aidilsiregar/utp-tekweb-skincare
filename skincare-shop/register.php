<?php
require_once 'config/database.php';

if(isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    
    // Validations
    if(empty($username) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields";
    } elseif(strlen($username) < 3) {
        $error = "Username must be at least 3 characters";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif($password != $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if($stmt->fetch()) {
            $error = "Username or email already exists";
        } else {
            // Create new user
            $hashed_password = md5($password);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, fullname, phone, role) VALUES (?, ?, ?, ?, ?, 'user')");
            
            if($stmt->execute([$username, $email, $hashed_password, $fullname, $phone])) {
                $success = "Registration successful! Please login.";
                // Clear form
                $_POST = [];
            } else {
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
    <title>Register - GlowSkincare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center py-12">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-5xl w-full mx-4">
        <div class="flex flex-col md:flex-row">
            <!-- Left Side - Info -->
            <div class="md:w-1/2 bg-gradient-to-br from-pink-500 to-purple-600 p-8 text-white flex flex-col justify-center">
                <i class="bi bi-flower2 text-5xl mb-4"></i>
                <h2 class="text-3xl font-bold mb-4">Join GlowSkincare</h2>
                <p class="mb-6">Create an account to enjoy exclusive benefits:</p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill"></i> Track your orders</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill"></i> Save favorite products</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill"></i> Get exclusive offers & discounts</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill"></i> Faster checkout process</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check-circle-fill"></i> Earn loyalty points</li>
                </ul>
                <div class="mt-8">
                    <p class="text-sm opacity-90">Already have an account?</p>
                    <a href="login.php" class="inline-block mt-2 bg-white text-pink-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                        Login Here →
                    </a>
                </div>
            </div>
            
            <!-- Right Side - Registration Form -->
            <div class="md:w-1/2 p-8">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Create Account</h1>
                    <p class="text-gray-600">Fill in your details to register</p>
                </div>
                
                <?php if($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <i class="bi bi-exclamation-triangle-fill mr-2"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                        <i class="bi bi-check-circle-fill mr-2"></i> <?= $success ?>
                        <br><a href="login.php" class="font-semibold underline mt-2 inline-block">Click here to login</a>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 mb-1 font-semibold">Full Name *</label>
                        <input type="text" name="fullname" value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-1 font-semibold">Username *</label>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                        <p class="text-xs text-gray-500 mt-1">Minimum 3 characters</p>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-1 font-semibold">Email Address *</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-1 font-semibold">Phone Number</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-1 font-semibold">Password *</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                        <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-1 font-semibold">Confirm Password *</label>
                        <input type="password" name="confirm_password" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                    
                    <div class="flex items-start gap-2">
                        <input type="checkbox" id="terms" required class="mt-1">
                        <label for="terms" class="text-sm text-gray-600">
                            I agree to the <a href="#" class="text-pink-500 hover:underline">Terms of Service</a> and 
                            <a href="#" class="text-pink-500 hover:underline">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="w-full bg-pink-500 text-white py-3 rounded-lg font-semibold hover:bg-pink-600 transition">
                        <i class="bi bi-person-plus"></i> Register Now
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <p class="text-gray-600">Or register with</p>
                    <div class="flex gap-4 justify-center mt-3">
                        <button class="bg-gray-100 p-2 rounded-lg hover:bg-gray-200 transition">
                            <i class="bi bi-google text-red-500"></i>
                        </button>
                        <button class="bg-gray-100 p-2 rounded-lg hover:bg-gray-200 transition">
                            <i class="bi bi-facebook text-blue-600"></i>
                        </button>
                        <button class="bg-gray-100 p-2 rounded-lg hover:bg-gray-200 transition">
                            <i class="bi bi-apple text-gray-800"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>