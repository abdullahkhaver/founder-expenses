<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Routing is working</p>

    <a href="/dashboard">Dashboard</a> |
    <a href="/login">Login</a>
</body>
</html>
