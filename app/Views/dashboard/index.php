<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Dashboard</h1>

<p>Welcome, <?= htmlspecialchars($name) ?></p>
<p>Role: <?= htmlspecialchars($role) ?></p>

<form method="POST" action="/logout">
    <button type="submit">Logout</button>
</form>

</body>
</html>
