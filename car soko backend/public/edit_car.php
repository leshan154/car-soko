<?php
require_once '../config/db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get car ID
if (!isset($_GET['id'])) {
    header("Location: manage_cars.php");
    exit;
}

$id = $_GET['id'];

// Fetch car data
$stmt = $conn->prepare("SELECT * FROM cars WHERE id=?");
$stmt->execute([$id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch brands for dropdown
$brands = $conn->query("SELECT * FROM brands")->fetchAll(PDO::FETCH_ASSOC);

$message = '';

if (isset($_POST['update_car'])) {
    $brand_id = $_POST['brand_id'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    // Handle car image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/cars/";
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
    } else {
        $image = $car['image']; // Keep existing image if no new upload
    }

    // Update car
    $stmt = $conn->prepare("UPDATE cars SET brand_id=?, model=?, year=?, price=?, image=?, description=?, status=? WHERE id=?");
    if ($stmt->execute([$brand_id, $model, $year, $price, $image, $description, $status, $id])) {
        $message = "Car updated successfully!";
        // Refresh data
        $stmt = $conn->prepare("SELECT * FROM cars WHERE id=?");
        $stmt->execute([$id]);
        $car = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "Failed to update car.";
    }
}
?>

<h2>Edit Car</h2>
<form method="post" enctype="multipart/form-data">
    <select name="brand_id" required>
        <?php foreach ($brands as $brand): ?>
            <option value="<?php echo $brand['id']; ?>" <?php if ($brand['id'] == $car['brand_id']) echo 'selected'; ?>>
                <?php echo $brand['name']; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <input type="text" name="model" value="<?php echo $car['model']; ?>" required><br><br>
    <input type="number" name="year" value="<?php echo $car['year']; ?>" required><br><br>
    <input type="number" step="0.01" name="price" value="<?php echo $car['price']; ?>" required><br><br>
    <input type="file" name="image"><br><br>
    <?php if ($car['image']): ?>
        <img src="../uploads/cars/<?php echo $car['image']; ?>" width="100"><br><br>
    <?php endif; ?>

    <textarea name="description"><?php echo $car['description']; ?></textarea><br><br>

    <select name="status" required>
        <option value="available" <?php if ($car['status'] == 'available') echo 'selected'; ?>>Available</option>
        <option value="sold" <?php if ($car['status'] == 'sold') echo 'selected'; ?>>Sold</option>
    </select><br><br>

    <button type="submit" name="update_car">Update Car</button>
</form>

<p><?php echo $message; ?></p>
<a href="manage_cars.php">Back to Manage Cars</a>
