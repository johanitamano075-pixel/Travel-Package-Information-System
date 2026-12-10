<?php
require_once "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid package ID.");
}

$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$id]);
$package = $stmt->fetch();

if (!$package) {
    die("Package not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Travel Package</title>
</head>
<body>

<h1>Travel Package Details</h1>

<p><strong>Package Number:</strong>
<?= htmlspecialchars($package['package_number']) ?></p>

<p><strong>Package Name:</strong>
<?= htmlspecialchars($package['package_name']) ?></p>

<p><strong>Destination:</strong>
<?= htmlspecialchars($package['destination']) ?></p>

<p><strong>Duration:</strong>
<?= htmlspecialchars($package['duration']) ?></p>

<p><strong>Price:</strong>
<?= htmlspecialchars($package['price']) ?></p>

<p><strong>Status:</strong>
<?= htmlspecialchars($package['status']) ?></p>

<a href="index.php">Back to Home</a>

</body>
</html>