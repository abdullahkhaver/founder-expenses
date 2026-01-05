<h1>Add Founder</h1>

<form method="POST" action="/founders/create">
    <label>Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Role</label><br>
    <select name="role">
        <option value="founder">Founder</option>
        <option value="advisor">Advisor</option>
    </select><br><br>

    <label>Share %</label><br>
    <input type="number" name="share_percentage" step="0.01" required><br><br>

    <label>Active</label>
    <input type="checkbox" name="active" value="1" checked><br><br>

    <button type="submit">Add</button>
</form>
