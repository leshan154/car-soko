<?php
require_once '../config/db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = '';

if (isset($_POST['add_brand'])) {
    $name = $_POST['name'];

    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $target_dir = "../uploads/brands/";
        $logo = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], $target_dir . $logo);
    } else {
        $logo = null;
    }

    // Insert brand
    $stmt = $conn->prepare("INSERT INTO brands (name, logo) VALUES (?, ?)");
    if ($stmt->execute([$name, $logo])) {
        $message = "Brand added successfully!";
    } else {
        $message = "Failed to add brand.";
    }
}
?>

<h2>Add Brand</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Brand Name" required><br><br>
    <input type="file" name="logo"><br><br>
    <button type="submit" name="add_brand">Add Brand</button>
</form>

<p><?php echo $message; ?></p>
<a href="dashboard.php">Back to Dashboard</a>
