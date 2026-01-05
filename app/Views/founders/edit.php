<h1>Edit Founder</h1>

<form method="POST" action="/founders/edit">
    <!-- Hidden ID field -->
    <input type="hidden" name="id" value="<?= $founder['id'] ?>">

    <label>Name</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($founder['name']) ?>" required><br><br>

    <label>Role</label><br>
    <select name="role" required>
        <option value="founder" <?= $founder['role'] == 'founder' ? 'selected' : '' ?>>Founder</option>
        <option value="advisor" <?= $founder['role'] == 'advisor' ? 'selected' : '' ?>>Advisor</option>
    </select><br><br>

    <label>Share %</label><br>
    <input type="number" name="share_percentage" step="0.01" value="<?= $founder['share_percentage'] ?>" required><br><br>

    <label>Active</label>
    <input type="checkbox" name="active" value="1" <?= $founder['active'] ? 'checked' : '' ?>><br><br>

    <button type="submit">Update</button>
</form>
