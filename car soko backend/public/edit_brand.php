<?php
require_once '../config/db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get brand ID
if (!isset($_GET['id'])) {
    header("Location: manage_brands.php");
    exit;
}

$id = $_GET['id'];

// Fetch brand data
$stmt = $conn->prepare("SELECT * FROM brands WHERE id=?");
$stmt->execute([$id]);
$brand = $stmt->fetch(PDO::FETCH_ASSOC);

$message = '';

if (isset($_POST['update_brand'])) {
    $name = $_POST['name'];

    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $target_dir = "../uploads/brands/";
        $logo = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], $target_dir . $logo);
    } else {
        $logo = $brand['logo']; // Keep existing logo if no new upload
    }

    // Update brand
    $stmt = $conn->prepare("UPDATE brands SET name=?, logo=? WHERE id=?");
    if ($stmt->execute([$name, $logo, $id])) {
        $message = "Brand updated successfully!";
        // Refresh data
        $stmt = $conn->prepare("SELECT * FROM brands WHERE id=?");
        $stmt->execute([$id]);
        $brand = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "Failed to update brand.";
    }
}
?>

<h2>Edit Brand</h2>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $brand['name']; ?>" required><br><br>
    <input type="file" name="logo"><br><br>
    <?php if ($brand['logo']): ?>
        <img src="../uploads/brands/<?php echo $brand['logo']; ?>" width="100"><br><br>
    <?php endif; ?>
    <button type="submit" name="update_brand">Update Brand</button>
</form>

<p><?php echo $message; ?></p>
<a href="manage_brands.php">Back to Manage Brands</a>
