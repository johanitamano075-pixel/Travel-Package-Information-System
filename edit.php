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

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $package_number = trim($_POST['package_number']);
    $package_name = trim($_POST['package_name']);
    $destination = trim($_POST['destination']);
    $duration = trim($_POST['duration']);
    $price = $_POST['price'];
    $status = $_POST['status'];

    if (
        empty($package_number) ||
        empty($package_name) ||
        empty($destination) ||
        empty($duration) ||
        $price === ""
    ) {
        $error = "All fields are required.";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Please enter a valid price.";
    } elseif (!in_array($status, ['Available', 'Unavailable'], true)) {
        $error = "Invalid status.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE packages SET
            package_number = ?,
            package_name = ?,
            destination = ?,
            duration = ?,
            price = ?,
            status = ?
            WHERE id = ?"
        );

        $stmt->execute([
            $package_number,
            $package_name,
            $destination,
            $duration,
            $price,
            $status,
            $id
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Travel Package</title>
</head>
<body>

<h1>Edit Travel Package</h1>

<p style="color:red;"><?= htmlspecialchars($error) ?></p>

<form method="POST">

    Package Number:<br>
    <input type="text" name="package_number"
    value="<?= htmlspecialchars($package['package_number']) ?>" required><br><br>

    Package Name:<br>
    <input type="text" name="package_name"
    value="<?= htmlspecialchars($package['package_name']) ?>" required><br><br>

    Destination:<br>
    <input type="text" name="destination"
    value="<?= htmlspecialchars($package['destination']) ?>" required><br><br>

    Duration:<br>
    <input type="text" name="duration"
    value="<?= htmlspecialchars($package['duration']) ?>" required><br><br>

    Price:<br>
    <input type="number" name="price" min="0" step="0.01"
    value="<?= htmlspecialchars($package['price']) ?>" required><br><br>

    Status:<br>
    <select name="status" required>
        <option value="Available"
            <?= $package['status'] === 'Available' ? 'selected' : '' ?>>
            Available
        </option>

        <option value="Unavailable"
            <?= $package['status'] === 'Unavailable' ? 'selected' : '' ?>>
            Unavailable
        </option>
    </select><br><br>

    <button type="submit">Update Package</button>

</form>

<br>
<a href="index.php">Back to Home</a>

</body>
</html>