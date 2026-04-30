<?php
if(!isset($pdo)) {
    require_once __DIR__ . '/../config/database.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>GlowSkincare - Toko Skincare & Kosmetik Premium</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            overflow-x: hidden;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #ff6b6b 0%, #c06c84 50%, #355c7d 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ff6b6b 0%, #c06c84 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .product-card {
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b 0%, #c06c84 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,107,107,0.4);
        }
        
        .category-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Dropdown menu style */
        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            min-width: 200px;
            z-index: 1000;
        }
        
        .dropdown-menu a {
            display: block;
            padding: 0.5rem 1rem;
            color: #374151;
            transition: all 0.2s;
        }
        
        .dropdown-menu a:hover {
            background-color: #f9fafb;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff6b6b 0%, #c06c84 100%);
            border-radius: 4px;
        }
        
        /* Loading Spinner */
        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #ff6b6b;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Line clamp */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Top Bar -->
    <div class="bg-gray-900 text-white text-sm py-2 hidden md:block">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center">
                <div class="flex space-x-4">
                    <span><i class="bi bi-telephone-fill mr-1"></i> +62 812-3456-7890</span>
                    <span><i class="bi bi-envelope-fill mr-1"></i> hello@glowskincare.com</span>
                </div>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-pink-400 transition"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="hover:text-pink-400 transition"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="hover:text-pink-400 transition"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="hover:text-pink-400 transition"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <i class="bi bi-flower2 text-3xl text-pink-500"></i>
                    <div>
                        <a href="index.php" class="text-2xl font-bold gradient-text">
                            GlowSkincare
                        </a>
                        <p class="text-xs text-gray-500 hidden md:block">Your Beauty, Our Priority</p>
                    </div>
                </div>
                
                <!-- Search Bar - Desktop -->
                <div class="hidden md:flex flex-1 max-w-md mx-8">
                    <form action="products.php" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="search" placeholder="Search products..." 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                            <button type="submit" class="absolute right-2 top-2 text-gray-500">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Icons & Menu -->
                <div class="flex items-center space-x-4">
                    <a href="cart.php" class="text-gray-700 hover:text-pink-500 relative">
                        <i class="bi bi-bag text-2xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php 
                            $cart_count = 0;
                            if(isset($_SESSION['cart'])) {
                                $cart_count = array_sum($_SESSION['cart']);
                            }
                            echo $cart_count;
                            ?>
                        </span>
                    </a>
                    
                    <?php if(isLoggedIn()): ?>
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button onclick="toggleDropdown()" class="flex items-center space-x-2 text-gray-700 hover:text-pink-500 focus:outline-none">
                                <i class="bi bi-person-circle text-2xl"></i>
                                <span class="hidden md:inline"><?= htmlspecialchars($_SESSION['username']) ?></span>
                                <i class="bi bi-chevron-down text-sm"></i>
                            </button>
                            <div id="user-dropdown" class="hidden dropdown-menu">
                                <a href="profile.php" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="bi bi-person mr-2"></i> My Profile
                                </a>
                                <a href="orders.php" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="bi bi-box mr-2"></i> My Orders
                                </a>
                                <?php if(isAdmin()): ?>
                                    <a href="admin/index.php" class="block px-4 py-2 hover:bg-gray-100">
                                        <i class="bi bi-speedometer2 mr-2"></i> Admin Dashboard
                                    </a>
                                <?php endif; ?>
                                <hr class="my-1">
                                <a href="logout.php" class="block px-4 py-2 text-red-500 hover:bg-gray-100">
                                    <i class="bi bi-box-arrow-right mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-pink-500">
                            <i class="bi bi-person text-2xl"></i>
                        </a>
                    <?php endif; ?>
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="md:hidden text-gray-700">
                        <i class="bi bi-list text-3xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex justify-center space-x-8 py-3 border-t">
                <a href="index.php" class="text-gray-700 hover:text-pink-500 font-medium transition">HOME</a>
                <a href="products.php" class="text-gray-700 hover:text-pink-500 font-medium transition">ALL PRODUCTS</a>
                <a href="products.php?category=Cleanser" class="text-gray-700 hover:text-pink-500 font-medium transition">CLEANSER</a>
                <a href="products.php?category=Toner" class="text-gray-700 hover:text-pink-500 font-medium transition">TONER</a>
                <a href="products.php?category=Moisturizer" class="text-gray-700 hover:text-pink-500 font-medium transition">MOISTURIZER</a>
                <a href="products.php?category=Serum" class="text-gray-700 hover:text-pink-500 font-medium transition">SERUM</a>
                <a href="products.php?category=Sunscreen" class="text-gray-700 hover:text-pink-500 font-medium transition">SUNSCREEN</a>
                <a href="about.php" class="text-gray-700 hover:text-pink-500 font-medium transition">ABOUT</a>
                <a href="contact.php" class="text-gray-700 hover:text-pink-500 font-medium transition">CONTACT</a>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden py-4 border-t">
                <!-- Search Bar Mobile -->
                <form action="products.php" method="GET" class="mb-4">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Search products..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                        <button type="submit" class="absolute right-2 top-2 text-gray-500">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
                
                <a href="index.php" class="block py-2 text-gray-700 hover:text-pink-500">HOME</a>
                <a href="products.php" class="block py-2 text-gray-700 hover:text-pink-500">ALL PRODUCTS</a>
                <a href="products.php?category=Cleanser" class="block py-2 text-gray-700 hover:text-pink-500 pl-4">- CLEANSER</a>
                <a href="products.php?category=Toner" class="block py-2 text-gray-700 hover:text-pink-500 pl-4">- TONER</a>
                <a href="products.php?category=Moisturizer" class="block py-2 text-gray-700 hover:text-pink-500 pl-4">- MOISTURIZER</a>
                <a href="products.php?category=Serum" class="block py-2 text-gray-700 hover:text-pink-500 pl-4">- SERUM</a>
                <a href="products.php?category=Sunscreen" class="block py-2 text-gray-700 hover:text-pink-500 pl-4">- SUNSCREEN</a>
                <a href="about.php" class="block py-2 text-gray-700 hover:text-pink-500">ABOUT</a>
                <a href="contact.php" class="block py-2 text-gray-700 hover:text-pink-500">CONTACT</a>
                
                <?php if(isLoggedIn()): ?>
                    <hr class="my-2">
                    <a href="profile.php" class="block py-2 text-gray-700 hover:text-pink-500">My Profile</a>
                    <a href="orders.php" class="block py-2 text-gray-700 hover:text-pink-500">My Orders</a>
                    <?php if(isAdmin()): ?>
                        <a href="admin/index.php" class="block py-2 text-gray-700 hover:text-pink-500">Admin Dashboard</a>
                    <?php endif; ?>
                    <a href="logout.php" class="block py-2 text-red-500">Logout</a>
                <?php else: ?>
                    <hr class="my-2">
                    <a href="login.php" class="block py-2 text-pink-500">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if(mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                mobileMenu.classList.toggle('hidden');
            });
        }
        
        // User dropdown toggle function
        function toggleDropdown() {
            const dropdown = document.getElementById('user-dropdown');
            if(dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('user-dropdown');
            const userButton = event.target.closest('.relative');
            
            if(dropdown && !userButton) {
                dropdown.classList.add('hidden');
            }
        });
        
        // Close mobile menu when clicking a link
        const mobileLinks = document.querySelectorAll('#mobile-menu a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
        
        // Loading animation
        function showLoader() {
            const loader = document.createElement('div');
            loader.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            loader.innerHTML = '<div class="loader"></div>';
            document.body.appendChild(loader);
            return loader;
        }
        
        function hideLoader(loader) {
            if(loader) loader.remove();
        }
    </script>