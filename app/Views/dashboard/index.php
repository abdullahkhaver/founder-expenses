<?php $title = "Dashboard"; ?>

<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-semibold mb-4">Founder Balances</h2>
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2">Founder</th>
                    <th class="px-4 py-2">Paid</th>
                    <th class="px-4 py-2">Company Owes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($balances as $b): ?>
                <tr class="border-t">
                    <td class="px-4 py-2"><?= htmlspecialchars($b['name']) ?></td>
                    <td class="px-4 py-2"><?= number_format($b['paid'],2) ?></td>
                    <td class="px-4 py-2"><?= number_format($b['owed'],2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
        <div class="flex flex-col space-y-3">
            <a href="/expenses" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center">View Expenses</a>
            <a href="/expenses/create" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-center">Add Expense</a>
            <a href="/founders" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded text-center">Manage Founders</a>
        </div>
    </div>
</div>
