<?php
require_once "config.php";

$stmt = $pdo->query("SELECT * FROM packages ORDER BY id DESC");
$packages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Travel Package Information System</title>
</head>
<body>

<h1>Travel Package Information System</h1>

<a href="create.php">Add New Package</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Package Number</th>
        <th>Package Name</th>
        <th>Destination</th>
        <th>Duration</th>
        <th>Price</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($packages as $package): ?>
    <tr>
        <td><?= htmlspecialchars($package['id']) ?></td>
        <td><?= htmlspecialchars($package['package_number']) ?></td>
        <td><?= htmlspecialchars($package['package_name']) ?></td>
        <td><?= htmlspecialchars($package['destination']) ?></td>
        <td><?= htmlspecialchars($package['duration']) ?></td>
        <td><?= htmlspecialchars($package['price']) ?></td>
        <td><?= htmlspecialchars($package['status']) ?></td>
        <td>
            <a href="view.php?id=<?= $package['id'] ?>">View</a> |
            <a href="edit.php?id=<?= $package['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $package['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>