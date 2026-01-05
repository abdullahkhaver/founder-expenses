<h1>Founders</h1>

<a href="/founders/create">Add Founder</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Role</th>
        <th>Share %</th>
        <th>Active</th>
        <th>Action</th>
    </tr>
    <?php foreach ($founders as $f): ?>
    <tr>
        <td><?= $f['id'] ?></td>
        <td><?= htmlspecialchars($f['name']) ?></td>
        <td><?= $f['role'] ?></td>
        <td><?= $f['share_percentage'] ?></td>
        <td><?= $f['active'] ? 'Yes' : 'No' ?></td>
        <td>
          <a href="/founders/edit?id=<?= $f['id'] ?>">Edit</a>

        </td>
    </tr>
    <?php endforeach; ?>
</table>
