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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['confirm'])) {
        $stmt = $pdo->prepare("DELETE FROM packages WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Travel Package</title>
</head>
<body>

<h1>Delete Travel Package</h1>

<p>Are you sure you want to delete this package?</p>

<p>
    <strong>Package Name:</strong>
    <?= htmlspecialchars($package['package_name']) ?>
</p>

<p>
    <strong>Destination:</strong>
    <?= htmlspecialchars($package['destination']) ?>
</p>

<form method="POST">
    <button type="submit" name="confirm" value="1">
        Yes, Delete
    </button>

    <a href="index.php">Cancel</a>
</form>

</body>
</html>
