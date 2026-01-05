<?php $title = "Expenses"; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Expense Management</h1>
                <p class="text-gray-600">Track and manage all expenses in one place</p>
            </div>
            <a href="/expenses/create"
               class="inline-flex items-center justify-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus-circle mr-2"></i>
                Add New Expense
            </a>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <i class="fas fa-receipt text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Expenses</p>
                        <p class="text-xl font-bold text-gray-800"><?= count($expenses) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                        <i class="fas fa-dollar-sign text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Amount</p>
                        <p class="text-xl font-bold text-gray-800">$<?= number_format(array_sum(array_column($expenses, 'amount')), 2) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                        <i class="fas fa-users text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Founders</p>
                        <p class="text-xl font-bold text-gray-800"><?= count(array_unique(array_column($expenses, 'founder_name'))) ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 shadow border border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center mr-3">
                        <i class="fas fa-folder text-indigo-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Categories</p>
                        <p class="text-xl font-bold text-gray-800"><?= count(array_unique(array_column($expenses, 'category_name'))) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-filter mr-2 text-blue-600"></i>
                Filter Expenses
            </h3>
            <div class="flex flex-wrap gap-3">
                <button class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg font-medium hover:bg-blue-200 transition-colors">
                    All
                </button>
                <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    This Month
                </button>
                <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    Last 30 Days
                </button>
                <button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    This Year
                </button>
            </div>
        </div>
    </div>

    <!-- Expenses Table -->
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
                                <i class="fas fa-heading mr-2"></i> Title
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-money-bill-wave mr-2"></i> Amount
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-folder mr-2"></i> Category
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-user mr-2"></i> Paid By
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2"></i> Date
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-sticky-note mr-2"></i> Notes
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
                    <?php foreach ($expenses as $index => $e): ?>
                    <tr class="hover:bg-gray-50 transition-colors duration-150 <?= $index % 2 == 0 ? 'bg-white' : 'bg-gray-50' ?>">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                #<?= $e['id'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900"><?= htmlspecialchars($e['title']) ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-green-600">
                                $<?= number_format($e['amount'], 2) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-tag mr-1 text-xs"></i>
                                <?= htmlspecialchars($e['category_name']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-sm mr-2">
                                    <?= strtoupper(substr($e['founder_name'], 0, 1)) ?>
                                </div>
                                <span class="font-medium text-gray-700"><?= htmlspecialchars($e['founder_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-gray-700"><?= date('M d, Y', strtotime($e['expense_date'])) ?></div>
                            <div class="text-sm text-gray-500"><?= date('D', strtotime($e['expense_date'])) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs">
                                <?php if (!empty($e['notes'])): ?>
                                    <div class="text-gray-600 truncate" title="<?= htmlspecialchars($e['notes']) ?>">
                                        <?= htmlspecialchars($e['notes']) ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400 italic">No notes</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <a href="/expenses/edit?id=<?= $e['id'] ?>"
                                   class="inline-flex items-center px-3 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors duration-200"
                                   title="Edit Expense">
                                    <i class="fas fa-edit mr-1"></i>
                                    <span class="hidden sm:inline">Edit</span>
                                </a>

                                <?php if($_SESSION['user_role'] == 'admin'): ?>
                                <form method="POST" action="/expenses/delete" class="inline">
                                    <input type="hidden" name="id" value="<?= $e['id'] ?>">
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this expense? This action cannot be undone.')"
                                            class="inline-flex items-center px-3 py-2 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors duration-200"
                                            title="Delete Expense">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        <span class="hidden sm:inline">Delete</span>
                                    </button>
                                </form>
                                <?php endif; ?>

                                <button class="inline-flex items-center px-3 py-2 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors duration-200"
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
        <?php if (empty($expenses)): ?>
        <div class="text-center py-12">
            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-receipt text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No expenses found</h3>
            <p class="text-gray-500 mb-6">Get started by adding your first expense</p>
            <a href="/expenses/create"
               class="inline-flex items-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-3 px-6 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300">
                <i class="fas fa-plus-circle mr-2"></i>
                Add Your First Expense
            </a>
        </div>
        <?php endif; ?>

        <!-- Table Footer -->
        <?php if (!empty($expenses)): ?>
        <div class="border-t border-gray-200 px-6 py-4 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                <div class="text-sm text-gray-600 mb-2 sm:mb-0">
                    Showing <span class="font-semibold"><?= count($expenses) ?></span> expenses
                </div>
                <div class="flex items-center space-x-4">
                    <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-chevron-left mr-2"></i> Previous
                    </button>
                    <span class="text-gray-700">Page 1 of 1</span>
                    <button class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Next <i class="fas fa-chevron-right ml-2"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Export Options -->
    <div class="mt-8 bg-white rounded-xl shadow-lg border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-1">Export Expenses</h3>
                <p class="text-gray-600">Download your expense data in various formats</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button class="inline-flex items-center px-4 py-2 bg-green-50 text-green-700 rounded-lg font-medium hover:bg-green-100 transition-colors">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </button>
                <button class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg font-medium hover:bg-blue-100 transition-colors">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </button>
                <button class="inline-flex items-center px-4 py-2 bg-gray-50 text-gray-700 rounded-lg font-medium hover:bg-gray-100 transition-colors">
                    <i class="fas fa-file-csv mr-2"></i> CSV
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Add tooltip functionality
    document.addEventListener('DOMContentLoaded', function() {
        const truncateElements = document.querySelectorAll('.truncate');
        truncateElements.forEach(el => {
            el.addEventListener('mouseenter', function() {
                if (this.scrollWidth > this.clientWidth) {
                    this.title = this.textContent;
                }
            });
        });
    });
</script>
