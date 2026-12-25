<?php
require_once 'data.php';
$page = $_GET['page'] ?? 'home';
$files = ['home' => 'home', 'login' => 'login', 'register' => 'login', 'search' => 'trip', 'trip-details' => 'trip'];
if (!isset($files[$page])) $page = 'home';
ob_start(); // keep the page HTML, so it can still redirect
require $files[$page] . '.php';
$content = ob_get_clean();
$user = isset($_SESSION['userId']) ? getUser($_SESSION['userId']) : null;
require_once "src/db.php";
$conn = getConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, inF navbar:

$page === 'home' ? 'text-primary' : ... = lien actif kaywlli khdar.
e(...) = fonction f data.php, katmna3 attaque XSS (chi wa7d ydkhl <script> f smito).
explode(' ', $user['fullName'])[0] → "Youssef Amrani" → Youssef.itial-scale=1.0">
  <title>CovoitGo · Travel Together, Save Together</title>
  <!-- Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="style.css">
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#15803D',
            'primary-light': '#DCFCE7',
            'gray-bg': '#F8FAFC',
          },
          fontFamily: { sans: ['Inter', 'sans-serif'] },
        },
      },
    };
  </script>
</head>
<body class="text-gray-800 antialiased">


  <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center gap-2 cursor-pointer" onclick="location.href='index.php'">
          <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center">
            <i data-lucide="car-front" class="w-5 h-5 text-white"></i>
          </div>
          <span class="text-xl font-bold text-gray-900">Covoit<span class="text-primary">Go</span></span>
        </div>
        <div class="hidden md:flex items-center gap-6 text-sm font-medium">
          <a href="index.php?page=home" class="cursor-pointer <?= $page === 'home' ? 'text-primary' : 'text-gray-600 hover:text-primary' ?> transition-all">Home</a>
          <a href="index.php?page=search" class="cursor-pointer <?= $page === 'search' ? 'text-primary' : 'text-gray-600 hover:text-primary' ?> transition-all">Find a Ride</a>
          <?php if ($user): ?>
            <a href="index.php?page=passenger-dashboard" class="cursor-pointer <?= $page === 'passenger-dashboard' ? 'text-primary' : 'text-gray-600 hover:text-primary' ?> transition-all">Dashboard</a>
            <a href="index.php?page=driver-dashboard" class="cursor-pointer <?= $page === 'driver-dashboard' ? 'text-primary' : 'text-gray-600 hover:text-primary' ?> transition-all">Driver</a>
          <?php endif; ?>
        </div>
        <div class="flex items-center gap-3">
          <?php if ($user): ?>
            <div class="flex items-center gap-3">
              <div class="hidden sm:flex items-center gap-2 bg-gray-bg rounded-full px-3 py-1.5">
                <img src="<?= e($user['avatar']) ?>" class="w-7 h-7 rounded-full object-cover" alt="">
                <span class="text-sm font-medium text-gray-700"><?= e(explode(' ', $user['fullName'])[0]) ?></span>
              </div>
              <a href="index.php?page=login&logout=1" class="text-sm text-gray-500 hover:text-red-600 flex items-center gap-1"><i data-lucide="log-out" class="w-4 h-4"></i> <span class="hidden sm:inline">Logout</span></a>
            </div>
          <?php else: ?>
            <a href="index.php?page=login" class="inline-block text-center text-sm font-medium text-gray-600 hover:text-primary transition-all">Login</a>
            <a href="index.php?page=register" class="inline-block text-center bg-primary text-white text-sm font-medium px-4 py-2 rounded-xl hover:bg-primary/90 transition-all">Register</a>
          <?php endif; ?>
          <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-gray-600">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
        </div>
      </div>
    </div>
    <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white px-4 py-3 space-y-2">
      <a href="index.php?page=home" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $page === 'home' ? 'bg-primary-light text-primary' : 'text-gray-600' ?> cursor-pointer">Home</a>
      <a href="index.php?page=search" class="block px-3 py-2 rounded-lg text-sm font-medium <?= $page === 'search' ? 'bg-primary-light text-primary' : 'text-gray-600' ?> cursor-pointer">Find a Ride</a>
      <?php if ($user): ?>
        <a href="index.php?page=passenger-dashboard" class="block px-3 py-2 rounded-lg text-sm font-medium cursor-pointer">Dashboard</a>
        <a href="index.php?page=driver-dashboard" class="block px-3 py-2 rounded-lg text-sm font-medium cursor-pointer">Driver</a>
      <?php endif; ?>
    </div>
  </nav>
<?= $content ?>

  <footer class="bg-white border-t border-gray-100 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center gap-2 mb-4">
            <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center">
              <i data-lucide="car-front" class="w-5 h-5 text-white"></i>
            </div>
            <span class="text-xl font-bold text-gray-900">Covoit<span class="text-primary">Go</span></span>
          </div>
          <p class="text-sm text-gray-500 leading-relaxed">Travel together, save together. The smart way to share rides across Morocco.</p>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900 mb-4 text-sm">Quick Links</h4>
          <ul class="space-y-2 text-sm text-gray-500">
            <li><a href="index.php?page=home" class="cursor-pointer hover:text-primary transition-all">Home</a></li>
            <li><a href="index.php?page=search" class="cursor-pointer hover:text-primary transition-all">Find a Ride</a></li>
            <li><a href="index.php?page=register" class="cursor-pointer hover:text-primary transition-all">Become a Driver</a></li>
          </ul>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900 mb-4 text-sm">Support</h4>
          <ul class="space-y-2 text-sm text-gray-500">
            <li><a class="cursor-pointer hover:text-primary transition-all">Help Center</a></li>
            <li><a class="cursor-pointer hover:text-primary transition-all">Safety</a></li>
            <li><a class="cursor-pointer hover:text-primary transition-all">Terms of Service</a></li>
          </ul>
        </div>
        <div>
          <h4 class="font-semibold text-gray-900 mb-4 text-sm">Contact</h4>
          <ul class="space-y-2 text-sm text-gray-500">
            <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4"></i> hello@covoitgo.ma</li>
            <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4"></i> +212 5 22 00 00 00</li>
            <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4"></i> Casablanca, Morocco</li>
          </ul>
        </div>
      </div>
      <div class="border-t border-gray-100 mt-8 pt-6 text-center text-xs text-gray-400">
        © 2026 CovoitGo. All rights reserved. Built with ❤️ in Morocco.
      </div>
    </div>
  </footer>
<?php if (isset($_SESSION['toast'])): ?>
<div class="toast bg-primary text-white px-5 py-3 rounded-xl shadow-lg text-sm"><?= e($_SESSION['toast']) ?></div>
<?php unset($_SESSION['toast']); endif; ?>
<script>
lucide.createIcons();
function toggleMobileMenu() { document.getElementById('mobile-menu').classList.toggle('hidden'); }
setTimeout(() => document.querySelector('.toast')?.remove(), 3500);
</script>
</body>
</html>