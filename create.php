<?php
require_once "config.php";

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
            "INSERT INTO packages
            (package_number, package_name, destination, duration, price, status)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $package_number,
            $package_name,
            $destination,
            $duration,
            $price,
            $status
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Travel Package</title>
</head>
<body>

<h1>Add New Travel Package</h1>

<p style="color:red;"><?= htmlspecialchars($error) ?></p>

<form method="POST">

    Package Number:<br>
    <input type="text" name="package_number" required><br><br>

    Package Name:<br>
    <input type="text" name="package_name" required><br><br>

    Destination:<br>
    <input type="text" name="destination" required><br><br>

    Duration:<br>
    <input type="text" name="duration" placeholder="3 Days / 2 Nights" required><br><br>

    Price:<br>
    <input type="number" name="price" min="0" step="0.01" required><br><br>

    Status:<br>
    <select name="status" required>
        <option value="Available">Available</option>
        <option value="Unavailable">Unavailable</option>
    </select><br><br>

    <button type="submit">Save Package</button>

</form>

<br>
<a href="index.php">Back to Home</a>

</body>
</html>