<?php $title = "Edit Expense"; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Edit Expense</h1>
                <div class="flex items-center text-gray-600">
                    <span class="mr-3">Expense ID:</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        #<?= $expense['id'] ?>
                    </span>
                </div>
            </div>
            <a href="/expenses"
               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Expenses
            </a>
        </div>

        <!-- Status Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center font-bold">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="ml-2 text-sm font-medium text-gray-700">Expense Created</div>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4"></div>
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                        2
                    </div>
                    <div class="ml-2 text-sm font-medium text-blue-600">Edit Details</div>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4"></div>
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold">
                        3
                    </div>
                    <div class="ml-2 text-sm font-medium text-gray-500">Save Changes</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <!-- Form Header -->
        <div class="border-b border-gray-200 px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                        <i class="fas fa-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Edit Expense Details</h2>
                        <p class="text-gray-600 text-sm">Update the information below and save changes</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Created on</div>
                    <div class="font-medium text-gray-700"><?= date('M d, Y', strtotime($expense['created_at'] ?? $expense['expense_date'])) ?></div>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form method="POST" action="/expenses/edit" class="p-6">
            <input type="hidden" name="id" value="<?= $expense['id'] ?>">

            <?php if (isset($error)): ?>
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                        <p class="text-red-700"><?= htmlspecialchars($error) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <p class="text-green-700"><?= htmlspecialchars($success) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Two Column Grid for Form Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Title Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-heading mr-2 text-blue-600"></i>
                            Expense Title *
                        </label>
                        <input
                            type="text"
                            name="title"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="Enter expense title"
                            value="<?= htmlspecialchars($expense['title']) ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">Clear descriptive title helps with tracking</p>
                    </div>

                    <!-- Amount Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-dollar-sign mr-2 text-green-600"></i>
                            Amount *
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">$</span>
                            </div>
                            <input
                                type="number"
                                name="amount"
                                step="0.01"
                                min="0"
                                required
                                class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                                placeholder="0.00"
                                value="<?= number_format($expense['amount'], 2, '.', '') ?>"
                            >
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Current amount: $<?= number_format($expense['amount'], 2) ?></p>
                    </div>

                    <!-- Date Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt mr-2 text-purple-600"></i>
                            Date *
                        </label>
                        <input
                            type="date"
                            name="expense_date"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            value="<?= $expense['expense_date'] ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">Original date: <?= date('M d, Y', strtotime($expense['expense_date'])) ?></p>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Category Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-folder mr-2 text-indigo-600"></i>
                            Category *
                        </label>
                        <div class="relative">
                            <select
                                name="category_id"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 appearance-none bg-white"
                            >
                                <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $expense['category_id'] == $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Current: <?= htmlspecialchars($expense['category_name']) ?></p>
                    </div>

                    <!-- Paid By Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-blue-600"></i>
                            Paid By *
                        </label>
                        <div class="relative">
                            <select
                                name="paid_by"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 appearance-none bg-white"
                            >
                                <?php foreach($founders as $f): ?>
                                <option value="<?= $f['id'] ?>" <?= $expense['paid_by'] == $f['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($f['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Currently assigned to: <?= htmlspecialchars($expense['founder_name']) ?></p>
                    </div>

                    <!-- Notes Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sticky-note mr-2 text-gray-600"></i>
                            Notes
                        </label>
                        <textarea
                            name="notes"
                            rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="Add any additional notes about this expense..."
                        ><?= htmlspecialchars($expense['notes']) ?></textarea>
                        <div class="flex justify-between items-center mt-2">
                            <p class="text-xs text-gray-500">Optional notes for this expense</p>
                            <span class="text-xs text-gray-400" id="charCount"><?= strlen($expense['notes'] ?? '') ?> characters</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Status Section -->
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-700 mb-4">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                    Current Status
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="text-sm text-gray-600 mb-1">Status</div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                            <span class="font-medium text-gray-800">Active</span>
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="text-sm text-gray-600 mb-1">Last Updated</div>
                        <div class="font-medium text-gray-800">
                            <?= isset($expense['updated_at']) ? date('M d, Y', strtotime($expense['updated_at'])) : 'Never' ?>
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="text-sm text-gray-600 mb-1">Receipt</div>
                        <div class="font-medium text-gray-800">
                            <?= !empty($expense['receipt_path']) ? 'Attached' : 'Not attached' ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="flex space-x-3">
                    <a href="/expenses/view?id=<?= $expense['id'] ?>"
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors inline-flex items-center">
                        <i class="fas fa-eye mr-2"></i>
                        View Details
                    </a>
                    <?php if($_SESSION['user_role'] == 'admin'): ?>
                    <form method="POST" action="/expenses/delete" class="inline" onsubmit="return confirmDelete()">
                        <input type="hidden" name="id" value="<?= $expense['id'] ?>">
                        <button type="submit"
                                class="px-4 py-2 bg-red-50 text-red-700 rounded-lg font-medium hover:bg-red-100 transition-colors inline-flex items-center">
                            <i class="fas fa-trash-alt mr-2"></i>
                            Delete
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

                <div class="flex space-x-4">
                    <a href="/expenses"
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors inline-flex items-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl inline-flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Update Expense
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Audit Log Sidebar -->
    <div class="mt-8 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-history mr-2 text-blue-600"></i>
            Recent Changes
        </h3>
        <div class="space-y-4">
            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-user-edit text-blue-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Editing in progress</p>
                    <p class="text-sm text-gray-600">You are currently editing this expense</p>
                    <p class="text-xs text-gray-500">Just now</p>
                </div>
            </div>

            <?php if (isset($expense['updated_at']) && $expense['updated_at'] != $expense['created_at']): ?>
            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-pen text-green-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Last updated</p>
                    <p class="text-sm text-gray-600">Expense was last modified</p>
                    <p class="text-xs text-gray-500"><?= date('M d, Y H:i', strtotime($expense['updated_at'])) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-plus text-indigo-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Created</p>
                    <p class="text-sm text-gray-600">Expense was originally created</p>
                    <p class="text-xs text-gray-500"><?= date('M d, Y', strtotime($expense['created_at'] ?? $expense['expense_date'])) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Character count for notes
    document.addEventListener('DOMContentLoaded', function() {
        const notesField = document.querySelector('textarea[name="notes"]');
        const charCount = document.getElementById('charCount');

        if (notesField && charCount) {
            notesField.addEventListener('input', function() {
                charCount.textContent = this.value.length + ' characters';
            });
        }

        // Amount field formatting
        const amountField = document.querySelector('input[name="amount"]');
        if (amountField) {
            amountField.addEventListener('blur', function() {
                if (this.value) {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            });
        }
    });

    // Confirm delete function
    function confirmDelete() {
        return confirm('Are you sure you want to permanently delete this expense? This action cannot be undone.');
    }
</script>
