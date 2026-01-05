<h1>Edit Expense</h1>

<form method="POST" action="/expenses/edit">
    <input type="hidden" name="id" value="<?= $expense['id'] ?>">

    <label>Title</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($expense['title']) ?>" required><br><br>

    <label>Amount</label><br>
    <input type="number" name="amount" step="0.01" value="<?= $expense['amount'] ?>" required><br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        <?php foreach($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $expense['category_id']==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Paid By</label><br>
    <select name="paid_by" required>
        <?php foreach($founders as $f): ?>
        <option value="<?= $f['id'] ?>" <?= $expense['paid_by']==$f['id']?'selected':'' ?>><?= htmlspecialchars($f['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Date</label><br>
    <input type="date" name="expense_date" value="<?= $expense['expense_date'] ?>" required><br><br>

    <label>Notes</label><br>
    <textarea name="notes"><?= htmlspecialchars($expense['notes']) ?></textarea><br><br>

    <button type="submit">Update Expense</button>
</form>
