<?php $title = "Edit Founder"; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Edit Founder</h1>
                <div class="flex items-center space-x-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        ID: #<?= $founder['id'] ?>
                    </span>
                    <span class="text-gray-600">
                        <i class="fas fa-user mr-1"></i>
                        <?= htmlspecialchars($founder['name']) ?>
                    </span>
                </div>
            </div>
            <a href="/founders"
               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Founders
            </a>
        </div>

        <!-- Status Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center font-bold">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="ml-2 text-sm font-medium text-gray-700">Founder Details</div>
                </div>
                <div class="flex-1 h-1 bg-gray-200 mx-4"></div>
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                        2
                    </div>
                    <div class="ml-2 text-sm font-medium text-blue-600">Edit Information</div>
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
                        <i class="fas fa-user-edit text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Edit Founder Information</h2>
                        <p class="text-gray-600 text-sm">Update the details below and save changes</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Current Status</div>
                    <div class="font-medium <?= $founder['active'] ? 'text-green-600' : 'text-red-600' ?>">
                        <?= $founder['active'] ? 'Active' : 'Inactive' ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form method="POST" action="/founders/edit" class="p-6">
            <input type="hidden" name="id" value="<?= $founder['id'] ?>">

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
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column - Basic Info -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
                        <i class="fas fa-user-circle mr-2 text-blue-600"></i>
                        Basic Information
                    </h3>

                    <!-- Name Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-blue-600"></i>
                            Full Name *
                        </label>
                        <input
                            type="text"
                            name="name"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="Enter founder's full name"
                            value="<?= htmlspecialchars($founder['name']) ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">Legal name of the founder</p>
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-blue-600"></i>
                            Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="founder@company.com"
                            value="<?= htmlspecialchars($founder['email'] ?? '') ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">For notifications and communication</p>
                    </div>

                    <!-- Phone Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-blue-600"></i>
                            Phone Number
                        </label>
                        <input
                            type="tel"
                            name="phone"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="+1 (555) 123-4567"
                            value="<?= htmlspecialchars($founder['phone'] ?? '') ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">Optional - for contact purposes</p>
                    </div>
                </div>

                <!-- Right Column - Role & Ownership -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
                        <i class="fas fa-briefcase mr-2 text-indigo-600"></i>
                        Role & Ownership
                    </h3>

                    <!-- Role Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-tag mr-2 text-indigo-600"></i>
                            Role *
                        </label>
                        <div class="relative">
                            <select
                                name="role"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200 appearance-none bg-white"
                            >
                                <option value="CEO" <?= ($founder['role'] == 'CEO') ? 'selected' : '' ?>>CEO - Chief Executive Officer</option>
                                <option value="CTO" <?= ($founder['role'] == 'CTO') ? 'selected' : '' ?>>CTO - Chief Technology Officer</option>
                                <option value="CFO" <?= ($founder['role'] == 'CFO') ? 'selected' : '' ?>>CFO - Chief Financial Officer</option>
                                <option value="CMO" <?= ($founder['role'] == 'CMO') ? 'selected' : '' ?>>CMO - Chief Marketing Officer</option>
                                <option value="COO" <?= ($founder['role'] == 'COO') ? 'selected' : '' ?>>COO - Chief Operating Officer</option>
                                <option value="Founder" <?= ($founder['role'] == 'Founder') ? 'selected' : '' ?>>Founder</option>
                                <option value="Co-Founder" <?= ($founder['role'] == 'Co-Founder') ? 'selected' : '' ?>>Co-Founder</option>
                                <option value="Advisor" <?= ($founder['role'] == 'Advisor') ? 'selected' : '' ?>>Advisor</option>
                                <option value="Investor" <?= ($founder['role'] == 'Investor') ? 'selected' : '' ?>>Investor</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Current role: <span class="font-medium"><?= htmlspecialchars($founder['role']) ?></span></p>
                    </div>

                    <!-- Share Percentage Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-chart-pie mr-2 text-green-600"></i>
                            Ownership Share *
                        </label>
                        <div class="space-y-4">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500">%</span>
                                </div>
                                <input
                                    type="number"
                                    name="share_percentage"
                                    step="0.01"
                                    min="0"
                                    max="100"
                                    required
                                    class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                                    placeholder="0.00"
                                    value="<?= number_format($founder['share_percentage'], 2, '.', '') ?>"
                                >
                            </div>
                            <!-- Share Visualization -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm text-gray-600">Current: <span class="font-medium"><?= number_format($founder['share_percentage'], 2) ?>%</span></span>
                                    <span class="text-sm font-medium text-gray-700" id="sharePreview"><?= number_format($founder['share_percentage'], 2) ?>%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full" id="shareBar" style="width: <?= min($founder['share_percentage'], 100) ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Percentage of company ownership (0-100%)</p>
                    </div>

                    <!-- Active Status -->
                    <div class="pt-4">
                        <div class="flex items-center justify-between p-4 <?= $founder['active'] ? 'bg-green-50 border border-green-200' : 'bg-gray-50 border border-gray-200' ?> rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full <?= $founder['active'] ? 'bg-green-100' : 'bg-gray-100' ?> flex items-center justify-center mr-3">
                                    <i class="fas <?= $founder['active'] ? 'fa-toggle-on text-green-600' : 'fa-toggle-off text-gray-600' ?>"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800">Active Status</div>
                                    <div class="text-sm text-gray-600">Is this founder currently active?</div>
                                </div>
                            </div>
                            <label class="inline-flex items-center cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="active"
                                    value="1"
                                    class="sr-only peer"
                                    <?= $founder['active'] ? 'checked' : '' ?>
                                >
                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Inactive founders won't appear in expense assignments</p>
                    </div>

                    <!-- Join Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-plus mr-2 text-purple-600"></i>
                            Join Date
                        </label>
                        <input
                            type="date"
                            name="join_date"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            value="<?= htmlspecialchars($founder['join_date'] ?? date('Y-m-d')) ?>"
                        >
                        <p class="text-xs text-gray-500 mt-2">Date when the founder joined the company</p>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                    Additional Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            Location
                        </label>
                        <input
                            type="text"
                            name="location"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="City, Country"
                            value="<?= htmlspecialchars($founder['location'] ?? '') ?>"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-link mr-2"></i>
                            LinkedIn Profile
                        </label>
                        <input
                            type="url"
                            name="linkedin"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                            placeholder="https://linkedin.com/in/username"
                            value="<?= htmlspecialchars($founder['linkedin'] ?? '') ?>"
                        >
                    </div>
                </div>
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-file-alt mr-2"></i>
                        Bio / Notes
                    </label>
                    <textarea
                        name="notes"
                        rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                        placeholder="Brief bio or additional notes about the founder..."
                    ><?= htmlspecialchars($founder['notes'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Founder Statistics -->
            <div class="mt-8 border-t border-gray-200 pt-6">
                <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
                    <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                    Founder Statistics
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="text-sm text-gray-600 mb-1">Total Expenses</div>
                        <div class="text-xl font-bold text-blue-700">$<?= number_format($founder['total_expenses'] ?? 0, 2) ?></div>
                        <div class="text-xs text-gray-500">All time</div>
                    </div>
                    <div class="bg-green-50 rounded-lg p-4">
                        <div class="text-sm text-gray-600 mb-1">Last Expense</div>
                        <div class="font-medium text-green-700">
                            <?= !empty($founder['last_expense_date']) ? date('M d, Y', strtotime($founder['last_expense_date'])) : 'Never' ?>
                        </div>
                        <div class="text-xs text-gray-500">Most recent</div>
                    </div>
                    <div class="bg-purple-50 rounded-lg p-4">
                        <div class="text-sm text-gray-600 mb-1">Expense Count</div>
                        <div class="text-xl font-bold text-purple-700"><?= $founder['expense_count'] ?? 0 ?></div>
                        <div class="text-xs text-gray-500">Total expenses</div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="flex space-x-3">
                    <a href="/founders/view?id=<?= $founder['id'] ?>"
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors inline-flex items-center">
                        <i class="fas fa-eye mr-2"></i>
                        View Profile
                    </a>
                    <a href="/expenses?founder=<?= $founder['id'] ?>"
                       class="px-4 py-2 bg-blue-50 text-blue-700 rounded-lg font-medium hover:bg-blue-100 transition-colors inline-flex items-center">
                        <i class="fas fa-receipt mr-2"></i>
                        View Expenses
                    </a>
                </div>

                <div class="flex space-x-4">
                    <a href="/founders"
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors inline-flex items-center">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg hover:shadow-xl inline-flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Update Founder
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Recent Activity -->
    <div class="mt-8 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-history mr-2 text-blue-600"></i>
            Recent Activity
        </h3>
        <div class="space-y-4">
            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-edit text-blue-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Currently editing</p>
                    <p class="text-sm text-gray-600">You are updating <?= htmlspecialchars($founder['name']) ?>'s information</p>
                    <p class="text-xs text-gray-500">Just now</p>
                </div>
            </div>

            <?php if (isset($founder['updated_at']) && $founder['updated_at'] != $founder['created_at']): ?>
            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-pen text-green-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Last updated</p>
                    <p class="text-sm text-gray-600">Founder information was last modified</p>
                    <p class="text-xs text-gray-500"><?= date('M d, Y H:i', strtotime($founder['updated_at'])) ?></p>
                </div>
            </div>
            <?php endif; ?>

            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-plus text-indigo-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Created</p>
                    <p class="text-sm text-gray-600">Founder was originally added</p>
                    <p class="text-xs text-gray-500"><?= date('M d, Y', strtotime($founder['created_at'] ?? date('Y-m-d'))) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    // Share percentage preview
    document.addEventListener('DOMContentLoaded', function() {
        const shareInput = document.querySelector('input[name="share_percentage"]');
        const sharePreview = document.getElementById('sharePreview');
        const shareBar = document.getElementById('shareBar');

        if (shareInput && sharePreview && shareBar) {
            function updateSharePreview() {
                const value = parseFloat(shareInput.value) || 0;
                const percentage = Math.min(100, Math.max(0, value));

                sharePreview.textContent = percentage.toFixed(2) + '%';
                shareBar.style.width = percentage + '%';

                // Update color based on percentage
                if (percentage > 100) {
                    shareBar.className = 'bg-gradient-to-r from-red-500 to-red-600 h-3 rounded-full';
                } else if (percentage > 50) {
                    shareBar.className = 'bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full';
                } else if (percentage > 25) {
                    shareBar.className = 'bg-gradient-to-r from-yellow-500 to-yellow-600 h-3 rounded-full';
                } else {
                    shareBar.className = 'bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full';
                }
            }

            shareInput.addEventListener('input', updateSharePreview);
            shareInput.addEventListener('change', updateSharePreview);
        }
    });
</script>
