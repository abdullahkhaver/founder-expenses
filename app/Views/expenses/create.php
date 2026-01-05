<?php $title = "Add Expense"; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Add New Expense</h1>
                <p class="text-gray-600">Record a new expense to track company spending</p>
            </div>
            <a href="/expenses"
               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Expenses
            </a>
        </div>

        <!-- Progress Steps -->
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                    1
                </div>
                <div class="ml-2 text-sm font-medium text-blue-600">Enter Details</div>
            </div>
            <div class="flex-1 h-1 bg-gray-200 mx-4"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold">
                    2
                </div>
                <div class="ml-2 text-sm font-medium text-gray-500">Review</div>
            </div>
            <div class="flex-1 h-1 bg-gray-200 mx-4"></div>
            <div class="flex items-center">
                <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center font-bold">
                    3
                </div>
                <div class="ml-2 text-sm font-medium text-gray-500">Confirm</div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <!-- Form Header -->
        <div class="border-b border-gray-200 px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center mr-4">
                    <i class="fas fa-plus text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Expense Details</h2>
                    <p class="text-gray-600 text-sm">Fill in all required information below</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form method="POST" action="/expenses/create" class="p-6">
            <?php if (isset($error)): ?>
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                        <p class="text-red-700"><?= htmlspecialchars($error) ?></p>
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
                            value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">e.g., Office Supplies, Software Subscription, Business Lunch</p>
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
                                value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>"
                            >
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Enter the total expense amount in USD</p>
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
                            value="<?= htmlspecialchars($_POST['expense_date'] ?? date('Y-m-d')) ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">Date when the expense was incurred</p>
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
                                <option value="">Select a category</option>
                                <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"
                                    <?= (($_POST['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Choose the appropriate expense category</p>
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
                                <option value="">Select founder</option>
                                <?php foreach($founders as $f): ?>
                                <option value="<?= $f['id'] ?>"
                                    <?= (($_POST['paid_by'] ?? '') == $f['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($f['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Select which founder paid for this expense</p>
                    </div>

                    <!-- Notes Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sticky-note mr-2 text-gray-600"></i>
                            Notes (Optional)
                        </label>
                        <textarea
                            name="notes"
                            rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="Add any additional notes about this expense..."
                        ><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                        <p class="text-xs text-gray-500 mt-2">Receipt details, vendor information, or other notes</p>
                    </div>
                </div>
            </div>

            <!-- Receipt Upload Section -->
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-700 mb-4">
                    <i class="fas fa-receipt mr-2"></i>
                    Receipt Attachment (Optional)
                </h3>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition-colors duration-200">
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 mb-2">Drag & drop your receipt here, or click to browse</p>
                    <p class="text-xs text-gray-500 mb-4">Supports JPG, PNG, PDF up to 5MB</p>
                    <button type="button" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                        <i class="fas fa-paperclip mr-2"></i>
                        Choose File
                    </button>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="/expenses"
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors inline-flex items-center">
                    <i class="fas fa-times mr-2"></i>
                    Cancel
                </a>

                <div class="flex space-x-4">
                    <button type="button"
                            class="px-6 py-3 border border-blue-300 text-blue-700 rounded-lg font-medium hover:bg-blue-50 transition-colors inline-flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Save as Draft
                    </button>

                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl inline-flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        Add Expense
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Quick Tips Sidebar -->
    <div class="mt-8 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
            Quick Tips
        </h3>
        <div class="space-y-4">
            <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                    <p class="font-medium text-gray-800">Be descriptive with titles</p>
                    <p class="text-sm text-gray-600">Use clear titles for easier tracking and reporting</p>
                </div>
            </div>
            <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                    <p class="font-medium text-gray-800">Include receipts</p>
                    <p class="text-sm text-gray-600">Upload receipts for better expense tracking and audits</p>
                </div>
            </div>
            <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div>
                    <p class="font-medium text-gray-800">Categorize correctly</p>
                    <p class="text-sm text-gray-600">Proper categorization helps with budgeting and analysis</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Set default date to today
    document.addEventListener('DOMContentLoaded', function() {
        const dateField = document.querySelector('input[name="expense_date"]');
        if (dateField && !dateField.value) {
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            dateField.value = formattedDate;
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
</script>
