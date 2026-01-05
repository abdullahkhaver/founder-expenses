<?php $title = "Dashboard"; ?>

<div class="max-w-7xl mx-auto">
    <!-- Header with Stats -->
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Dashboard Overview</h1>
        <p class="text-gray-600">Welcome back! Here's your expense management summary</p>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm mb-1">Total Expenses</p>
                    <p class="text-2xl font-bold">$<?= number_format(array_sum(array_column($balances, 'paid')) + array_sum(array_column($balances, 'owed')), 2) ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-receipt text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm mb-1">Company Owes</p>
                    <p class="text-2xl font-bold">$<?= number_format(array_sum(array_column($balances, 'owed')), 2) ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-hand-holding-usd text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-cyan-500 to-cyan-600 text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-cyan-100 text-sm mb-1">Total Founders</p>
                    <p class="text-2xl font-bold"><?= count($balances) ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Founder Balances Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="border-b border-gray-200 px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-balance-scale mr-3 text-blue-600"></i>
                        Founder Balances
                    </h2>
                    <span class="text-sm text-blue-600 font-medium bg-blue-100 px-3 py-1 rounded-full">
                        <?= count($balances) ?> Founders
                    </span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-user mr-2"></i> Founder
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-money-bill-wave mr-2"></i> Paid
                                </div>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-building mr-2"></i> Company Owes
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($balances as $index => $b): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                                        <?= strtoupper(substr($b['name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900"><?= htmlspecialchars($b['name']) ?></div>
                                        <div class="text-xs text-gray-500">Founder</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-green-600 font-bold">$<?= number_format($b['paid'], 2) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-blue-600 font-bold">$<?= number_format($b['owed'], 2) ?></div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
                <div class="flex justify-between items-center text-sm text-gray-600">
                    <span>Total Balance Summary</span>
                    <span class="font-semibold">
                        $<?= number_format(array_sum(array_column($balances, 'owed')) - array_sum(array_column($balances, 'paid')), 2) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Recent Activity -->
        <div class="space-y-8">
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="border-b border-gray-200 px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-bolt mr-3 text-green-600"></i>
                        Quick Actions
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="/expenses/create"
                           class="group bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg p-4 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mr-3">
                                    <i class="fas fa-plus"></i>
                                </div>
                                <div>
                                    <div class="font-bold">Add Expense</div>
                                    <div class="text-sm text-green-100">Record new expense</div>
                                </div>
                            </div>
                        </a>

                        <a href="/expenses"
                           class="group bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg p-4 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mr-3">
                                    <i class="fas fa-list"></i>
                                </div>
                                <div>
                                    <div class="font-bold">View Expenses</div>
                                    <div class="text-sm text-blue-100">All expenses list</div>
                                </div>
                            </div>
                        </a>

                        <a href="/founders"
                           class="group bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg p-4 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mr-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <div class="font-bold">Manage Founders</div>
                                    <div class="text-sm text-purple-100">Edit founder details</div>
                                </div>
                            </div>
                        </a>

                        <a href="/categories"
                           class="group bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-lg p-4 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mr-3">
                                    <i class="fas fa-folder"></i>
                                </div>
                                <div>
                                    <div class="font-bold">Categories</div>
                                    <div class="text-sm text-indigo-100">Manage expense types</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Card -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="border-b border-gray-200 px-6 py-4 bg-gradient-to-r from-orange-50 to-amber-50">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center">
                            <i class="fas fa-history mr-3 text-orange-600"></i>
                            Recent Activity
                        </h2>
                        <span class="text-sm text-orange-600 font-medium">Today</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <i class="fas fa-receipt text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-800">New expense added</p>
                                <p class="text-sm text-gray-600">Coffee supplies - $24.50</p>
                            </div>
                            <span class="text-xs text-gray-500">10 min ago</span>
                        </div>

                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                <i class="fas fa-user-plus text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-800">Founder updated</p>
                                <p class="text-sm text-gray-600">John Doe's balance adjusted</p>
                            </div>
                            <span class="text-xs text-gray-500">2 hours ago</span>
                        </div>

                        <div class="flex items-center p-3 bg-purple-50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                                <i class="fas fa-file-invoice-dollar text-purple-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-800">Report generated</p>
                                <p class="text-sm text-gray-600">Monthly expense summary</p>
                            </div>
                            <span class="text-xs text-gray-500">Yesterday</span>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <a href="/expenses" class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                            <span>View all activities</span>
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Section -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-6 border border-gray-200">
            <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                <i class="fas fa-chart-pie mr-2 text-blue-600"></i>
                Expense Distribution
            </h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Operations</span>
                        <span class="text-sm font-medium text-gray-700">42%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: 42%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Marketing</span>
                        <span class="text-sm font-medium text-gray-700">28%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: 28%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Development</span>
                        <span class="text-sm font-medium text-gray-700">18%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-600 h-2 rounded-full" style="width: 18%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Other</span>
                        <span class="text-sm font-medium text-gray-700">12%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-600 h-2 rounded-full" style="width: 12%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
            <h3 class="font-bold text-gray-700 mb-4 flex items-center">
                <i class="fas fa-lightbulb mr-2 text-indigo-600"></i>
                Tips & Suggestions
            </h3>
            <div class="space-y-4">
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                    <div>
                        <p class="font-medium text-gray-800">Update expense categories regularly</p>
                        <p class="text-sm text-gray-600">Keep your expense tracking organized</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
                    <div>
                        <p class="font-medium text-gray-800">Review outstanding balances</p>
                        <p class="text-sm text-gray-600"><?= count($balances) ?> founders have pending balances</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-file-export text-blue-500 mt-1 mr-3"></i>
                    <div>
                        <p class="font-medium text-gray-800">Export monthly reports</p>
                        <p class="text-sm text-gray-600">Generate reports for better insights</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Font Awesome if not already in layout -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
