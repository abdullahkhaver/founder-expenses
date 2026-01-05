<h1>Expenses</h1>

<a href="/expenses/create">Add Expense</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Amount</th>
        <th>Category</th>
        <th>Paid By</th>
        <th>Date</th>
        <th>Notes</th>
        <th>Action</th>
    </tr>
    <?php foreach ($expenses as $e): ?>
    <tr>
        <td><?= $e['id'] ?></td>
        <td><?= htmlspecialchars($e['title']) ?></td>
        <td><?= number_format($e['amount'],2) ?></td>
        <td><?= htmlspecialchars($e['category_name']) ?></td>
        <td><?= htmlspecialchars($e['founder_name']) ?></td>
        <td><?= $e['expense_date'] ?></td>
        <td><?= htmlspecialchars($e['notes']) ?></td>
        <td>
            <a href="/expenses/edit?id=<?= $e['id'] ?>">Edit</a>
            <?php if($_SESSION['user_role']=='admin'): ?>
                <form method="POST" action="/expenses/delete" style="display:inline">
                    <input type="hidden" name="id" value="<?= $e['id'] ?>">
                    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
