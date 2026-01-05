<h1>Add Expense</h1>

<form method="POST" action="/expenses/create">
    <label>Title</label><br>
    <input type="text" name="title" required><br><br>

    <label>Amount</label><br>
    <input type="number" name="amount" step="0.01" required><br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        <?php foreach($categories as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Paid By</label><br>
    <select name="paid_by" required>
        <?php foreach($founders as $f): ?>
        <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Date</label><br>
    <input type="date" name="expense_date" required><br><br>

    <label>Notes</label><br>
    <textarea name="notes"></textarea><br><br>

    <button type="submit">Add Expense</button>
</form>
