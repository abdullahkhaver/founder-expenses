<?php $title = "Founders"; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Founder Management</h1>
                <p class="text-gray-600">Manage company founders, their roles, and ownership shares</p>
            </div>
            <a href="/founders/create"
               class="inline-flex items-center justify-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                <i class="fas fa-user-plus mr-2"></i>
                Add New Founder
            </a>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Founders</p>
                        <p class="text-xl font-bold text-gray-800"><?= count($founders) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                        <i class="fas fa-user-check text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Active Founders</p>
                        <p class="text-xl font-bold text-gray-800"><?= count(array_filter($founders, fn($f) => $f['active'])) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                        <i class="fas fa-chart-pie text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Share</p>
                        <p class="text-xl font-bold text-gray-800"><?= array_sum(array_column($founders, 'share_percentage')) ?>%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center mr-3">
                        <i class="fas fa-crown text-indigo-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">CEOs</p>
                        <p class="text-xl font-bold text-gray-800"><?= count(array_filter($founders, fn($f) => strtolower($f['role']) == 'ceo')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input
                        type="text"
                        placeholder="Search founders by name or role..."
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                    >
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <button class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg font-medium hover:bg-blue-200 transition-colors">
                    All Founders
                </button>
                <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    Active Only
                </button>
                <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    Inactive
                </button>
                <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    By Share %
                </button>
            </div>
        </div>
    </div>

    <!-- Founders Table -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-50 to-indigo-50">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-hashtag mr-2"></i> ID
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-user mr-2"></i> Founder
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-briefcase mr-2"></i> Role
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-chart-pie mr-2"></i> Share
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-toggle-on mr-2"></i> Status
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-cog mr-2"></i> Actions
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($founders as $index => $f): ?>
                    <tr class="hover:bg-gray-50 transition-colors duration-150 <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                #<?= $f['id'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-lg mr-3 shadow">
                                    <?= strtoupper(substr($f['name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900"><?= htmlspecialchars($f['name']) ?></div>
                                    <div class="text-sm text-gray-500">Founder</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            $roleColor = match(strtolower($f['role'])) {
                                'ceo' => 'bg-purple-100 text-purple-800',
                                'cto' => 'bg-blue-100 text-blue-800',
                                'cmo' => 'bg-pink-100 text-pink-800',
                                'cfo' => 'bg-green-100 text-green-800',
                                default => 'bg-gray-100 text-gray-800'
                            };
                            ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $roleColor ?>">
                                <i class="fas fa-briefcase mr-1 text-xs"></i>
                                <?= htmlspecialchars($f['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-gray-800"><?= $f['share_percentage'] ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: <?= min($f['share_percentage'], 100) ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <?php if ($f['active']): ?>
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                                    <span class="text-green-700 font-medium">Active</span>
                                </div>
                                <?php else: ?>
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-red-500 mr-2"></div>
                                    <span class="text-red-700 font-medium">Inactive</span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <a href="/founders/edit?id=<?= $f['id'] ?>"
                                   class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors duration-200"
                                   title="Edit Founder">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit
                                </a>

                                <a href="/expenses?founder=<?= $f['id'] ?>"
                                   class="inline-flex items-center px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition-colors duration-200"
                                   title="View Expenses">
                                    <i class="fas fa-receipt mr-2"></i>
                                    Expenses
                                </a>

                                <button class="inline-flex items-center px-4 py-2 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-200"
                                        title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <?php if (empty($founders)): ?>
        <div class="text-center py-12">
            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-users text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No founders found</h3>
            <p class="text-gray-500 mb-6">Get started by adding your first founder</p>
            <a href="/founders/create"
               class="inline-flex items-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300">
                <i class="fas fa-user-plus mr-2"></i>
                Add Your First Founder
            </a>
        </div>
        <?php endif; ?>

        <!-- Table Footer -->
        <?php if (!empty($founders)): ?>
        <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                <div class="text-sm text-gray-600 mb-2 sm:mb-0">
                    Showing <span class="font-semibold"><?= count($founders) ?></span> founders
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Share Distribution:</span>
                    <div class="flex items-center space-x-1">
                        <?php
                        $totalShare = array_sum(array_column($founders, 'share_percentage'));
                        $shareStatus = $totalShare == 100 ? 'text-green-600' : ($totalShare < 100 ? 'text-yellow-600' : 'text-red-600');
                        ?>
                        <span class="font-bold <?= $shareStatus ?>"><?= $totalShare ?>%</span>
                        <?php if ($totalShare != 100): ?>
                        <span class="text-xs px-2 py-1 bg-<?= $totalShare < 100 ? 'yellow' : 'red' ?>-100 text-<?= $totalShare < 100 ? 'yellow' : 'red' ?>-800 rounded">
                            <?= $totalShare < 100 ? 'Under' : 'Over' ?> 100%
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Share Distribution Visualization -->
    <?php if (!empty($founders)): ?>
    <div class="mt-8 bg-white rounded-xl shadow-lg border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-chart-pie mr-2 text-blue-600"></i>
                Ownership Distribution
            </h3>
            <span class="text-sm text-gray-500">
                <?= array_sum(array_column($founders, 'share_percentage')) ?>% Total
            </span>
        </div>

        <div class="space-y-4">
            <?php foreach ($founders as $f): ?>
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-sm mr-2">
                            <?= strtoupper(substr($f['name'], 0, 1)) ?>
                        </div>
                        <span class="font-medium text-gray-700"><?= htmlspecialchars($f['name']) ?></span>
                        <?php if (!$f['active']): ?>
                        <span class="ml-2 text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded">Inactive</span>
                        <?php endif; ?>
                    </div>
                    <span class="font-bold text-blue-600"><?= $f['share_percentage'] ?>%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full"
                         style="width: <?= min($f['share_percentage'], 100) ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
            <h4 class="font-semibold text-gray-800 mb-3">Bulk Actions</h4>
            <div class="space-y-3">
                <button class="w-full px-4 py-2 bg-white text-blue-700 border border-blue-300 rounded-lg font-medium hover:bg-blue-50 transition-colors">
                    <i class="fas fa-file-export mr-2"></i> Export Founders List
                </button>
                <button class="w-full px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i> Update All Shares
                </button>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
            <h4 class="font-semibold text-gray-800 mb-3">Reports</h4>
            <div class="space-y-3">
                <button class="w-full px-4 py-2 bg-white text-green-700 border border-green-300 rounded-lg font-medium hover:bg-green-50 transition-colors">
                    <i class="fas fa-file-invoice-dollar mr-2"></i> Expense Report
                </button>
                <button class="w-full px-4 py-2 bg-white text-green-700 border border-green-300 rounded-lg font-medium hover:bg-green-50 transition-colors">
                    <i class="fas fa-chart-bar mr-2"></i> Share Analysis
                </button>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-50 to-violet-50 rounded-xl p-6 border border-purple-200">
            <h4 class="font-semibold text-gray-800 mb-3">Settings</h4>
            <div class="space-y-3">
                <button class="w-full px-4 py-2 bg-white text-purple-700 border border-purple-300 rounded-lg font-medium hover:bg-purple-50 transition-colors">
                    <i class="fas fa-sliders-h mr-2"></i> Founder Settings
                </button>
                <button class="w-full px-4 py-2 bg-white text-purple-700 border border-purple-300 rounded-lg font-medium hover:bg-purple-50 transition-colors">
                    <i class="fas fa-user-shield mr-2"></i> Permissions
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[type="text"]');
        const tableRows = document.querySelectorAll('tbody tr');

        if (searchInput && tableRows.length > 0) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
