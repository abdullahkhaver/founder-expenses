<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Founder Expenses' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<div class="flex flex-col lg:flex-row min-h-screen">
    <!-- Sidebar for mobile (hidden by default) -->
    <div class="lg:hidden fixed inset-0 z-40 bg-blue-900 bg-opacity-75 hidden" id="mobileSidebar">
        <div class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-blue-800 to-blue-900 text-white flex flex-col transform transition-transform duration-300 ease-in-out -translate-x-full" id="sidebarMenu">
            <div class="p-6 flex justify-between items-center border-b border-blue-700">
                <div class="text-xl font-bold">Founder Expenses</div>
                <button id="closeSidebar" class="lg:hidden text-2xl">×</button>
            </div>
            <nav class="flex-1 p-4 space-y-1">
                <a href="/dashboard" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <span class="mr-3">📊</span> Dashboard
                </a>
                <a href="/expenses" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <span class="mr-3">💰</span> Expenses
                </a>
                <a href="/founders" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <span class="mr-3">👤</span> Founders
                </a>
                <a href="/categories" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <span class="mr-3">📂</span> Categories
                </a>
                <a href="/logout" class="flex items-center px-4 py-3 rounded-lg hover:bg-red-600 transition-colors duration-200 text-red-300 mt-8">
                    <span class="mr-3">🚪</span> Logout
                </a>
            </nav>
        </div>
    </div>

    <!-- Sidebar for desktop -->
    <div class="hidden lg:flex w-64 bg-gradient-to-b from-blue-800 to-blue-900 text-white flex-col shadow-xl">
        <div class="p-6 text-xl font-bold border-b border-blue-700">
            <span class="flex items-center">
                <span class="mr-2">💼</span>
                Founder Expenses
            </span>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="/dashboard" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 <?= ($title ?? '') === 'Dashboard' ? 'bg-blue-700' : '' ?>">
                <span class="mr-3">📊</span> Dashboard
            </a>
            <a href="/expenses" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 <?= ($title ?? '') === 'Expenses' ? 'bg-blue-700' : '' ?>">
                <span class="mr-3">💰</span> Expenses
            </a>
            <a href="/founders" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 <?= ($title ?? '') === 'Founders' ? 'bg-blue-700' : '' ?>">
                <span class="mr-3">👤</span> Founders
            </a>
            <a href="/categories" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 <?= ($title ?? '') === 'Categories' ? 'bg-blue-700' : '' ?>">
                <span class="mr-3">📂</span> Categories
            </a>
            <a href="/logout" class="flex items-center px-4 py-3 rounded-lg hover:bg-red-600 transition-colors duration-200 text-red-300 mt-8">
                <span class="mr-3">🚪</span> Logout
            </a>
        </nav>
        <div class="p-4 text-xs text-blue-300 border-t border-blue-700">
            <p>© <?= date('Y') ?> Founder Expenses</p>
            <p class="mt-1">v1.0.0</p>
        </div>
    </div>

    <!-- Main content -->
    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Top bar -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <button id="openSidebar" class="lg:hidden mr-4 text-blue-600 hover:text-blue-800">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800"><?= $title ?? '' ?></h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="hidden sm:block bg-blue-50 text-blue-700 px-4 py-2 rounded-full text-sm font-medium">
                            👋 Welcome, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Guest') ?>
                        </div>
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-medium">
                            <?= strtoupper(substr(htmlspecialchars($_SESSION['user_name'] ?? 'G'), 0, 1)) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page content -->
        <div class="flex-1 p-4 sm:p-6 lg:p-8 overflow-auto">
            <div class="max-w-7xl mx-auto">
                <?= $content ?? '' ?>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-white border-t border-gray-200 py-4 px-6">
            <div class="text-sm text-gray-500 text-center sm:text-left">
                <p>Founder Expenses System • © <?= date('Y') ?> • All rights reserved</p>
            </div>
        </div>
    </div>
</div>

<script>
    // Mobile sidebar functionality
    document.addEventListener('DOMContentLoaded', function() {
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const sidebarMenu = document.getElementById('sidebarMenu');

        if (openBtn) {
            openBtn.addEventListener('click', function() {
                mobileSidebar.classList.remove('hidden');
                setTimeout(() => {
                    sidebarMenu.classList.remove('-translate-x-full');
                }, 10);
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                sidebarMenu.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileSidebar.classList.add('hidden');
                }, 300);
            });
        }

        // Close sidebar when clicking outside
        mobileSidebar.addEventListener('click', function(e) {
            if (e.target === mobileSidebar) {
                sidebarMenu.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileSidebar.classList.add('hidden');
                }, 300);
            }
        });
    });
</script>
</body>
</html>
