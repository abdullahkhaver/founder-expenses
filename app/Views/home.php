<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - Founder Expenses</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 rounded-lg gradient-bg flex items-center justify-center">
                        <i class="fas fa-chart-line text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-800">Founder Expenses</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="/dashboard" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-300 flex items-center space-x-2">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/login" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2 rounded-full font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:-translate-y-0.5 flex items-center space-x-2">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                </div>

                <!-- Mobile menu button -->
                <button id="mobileMenuButton" class="md:hidden text-gray-600 hover:text-blue-600">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile menu -->
            <div id="mobileMenu" class="md:hidden hidden pb-4">
                <div class="flex flex-col space-y-4 mt-4">
                    <a href="/dashboard" class="text-gray-700 hover:text-blue-600 font-medium py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors duration-300 flex items-center space-x-3">
                        <i class="fas fa-tachometer-alt w-6"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/login" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-4 rounded-lg font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center space-x-3">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
            <!-- Left Content -->
            <div class="lg:w-1/2">
                <div class="mb-8">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-800 text-sm font-medium mb-6">
                        <i class="fas fa-check-circle mr-2"></i>
                        Routing System Active
                    </div>

                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                        <?= htmlspecialchars($title) ?>
                    </h1>

                    <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                        Welcome to the Founder Expenses Management System.
                        Our routing system is fully functional and ready to help you
                        manage expenses efficiently.
                    </p>
                </div>

                <!-- Feature Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    <div class="bg-white rounded-xl p-6 shadow-lg card-hover border-l-4 border-blue-500">
                        <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mb-4">
                            <i class="fas fa-route text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Routing Status</h3>
                        <p class="text-gray-600">All routes are properly configured and operational.</p>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-lg card-hover border-l-4 border-indigo-500">
                        <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center mb-4">
                            <i class="fas fa-bolt text-indigo-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">System Ready</h3>
                        <p class="text-gray-600">Your expense management system is fully functional.</p>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 border border-blue-100">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Quick Access</h3>
                    <div class="flex flex-wrap gap-4">
                        <a href="/dashboard" class="flex items-center space-x-3 bg-white text-blue-700 font-medium px-6 py-3 rounded-lg shadow hover:shadow-md transition-all duration-300 hover:bg-blue-50">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Go to Dashboard</span>
                        </a>
                        <a href="/login" class="flex items-center space-x-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium px-6 py-3 rounded-lg shadow hover:shadow-lg transition-all duration-300 hover:from-blue-700 hover:to-indigo-700">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Login to System</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Content - Illustration -->
            <div class="lg:w-1/2">
                <div class="relative">
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl p-12 text-white shadow-2xl">
                        <div class="text-center">
                            <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-8">
                                <i class="fas fa-check text-5xl"></i>
                            </div>
                            <h2 class="text-3xl font-bold mb-4">System Verified</h2>
                            <p class="text-blue-100 text-lg mb-8">
                                All routes are properly configured and the system is ready for use.
                            </p>
                            <div class="space-y-4">
                                <div class="flex items-center justify-center space-x-3">
                                    <i class="fas fa-check-circle text-green-300"></i>
                                    <span>Routing Engine: Active</span>
                                </div>
                                <div class="flex items-center justify-center space-x-3">
                                    <i class="fas fa-check-circle text-green-300"></i>
                                    <span>Template System: Ready</span>
                                </div>
                                <div class="flex items-center justify-center space-x-3">
                                    <i class="fas fa-check-circle text-green-300"></i>
                                    <span>Database: Connected</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating elements -->
                    <div class="absolute -top-6 -right-6 w-16 h-16 bg-yellow-400 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-bolt text-white text-2xl"></i>
                    </div>
                    <div class="absolute -bottom-6 -left-6 w-20 h-20 bg-green-400 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-lock text-white text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="mt-20 pt-12 border-t border-gray-200">
            <div class="text-center max-w-3xl mx-auto">
                <h3 class="text-3xl font-bold text-gray-800 mb-6">Ready to Manage Expenses?</h3>
                <p class="text-gray-600 text-lg mb-10">
                    Start by logging into your dashboard to manage expenses, track spending,
                    and generate reports for your startup.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="/login" class="inline-flex items-center justify-center space-x-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold px-10 py-4 rounded-full text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                        <i class="fas fa-rocket"></i>
                        <span>Get Started Now</span>
                    </a>
                    <a href="/dashboard" class="inline-flex items-center justify-center space-x-3 bg-white text-blue-700 font-bold px-10 py-4 rounded-full text-lg border-2 border-blue-200 hover:bg-blue-50 transition-all duration-300">
                        <i class="fas fa-eye"></i>
                        <span>Preview Dashboard</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-gray-600">
                <p class="mb-2">© <?= date('Y') ?> Founder Expenses Management System. All rights reserved.</p>
                <p class="text-sm text-gray-500">Secure • Reliable • Efficient</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');

            // Toggle icon
            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-bars')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuButton = document.getElementById('mobileMenuButton');

            if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                if (!mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                    const icon = mobileMenuButton.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        });
    </script>
</body>
</html>
