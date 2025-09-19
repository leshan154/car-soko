<?php
require_once '../config/db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch brands for dropdown
$brands = $conn->query("SELECT * FROM brands")->fetchAll(PDO::FETCH_ASSOC);

$message = '';

if (isset($_POST['add_car'])) {
    $brand_id = $_POST['brand_id'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Handle car image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/cars/";
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
    } else {
        $image = null;
    }

    // Insert car
    $stmt = $conn->prepare("INSERT INTO cars (brand_id, model, year, price, image, description) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$brand_id, $model, $year, $price, $image, $description])) {
        $message = "Car added successfully!";
    } else {
        $message = "Failed to add car.";
    }
}
?>

<h2>Add Car</h2>
<form method="post" enctype="multipart/form-data">
    <select name="brand_id" required>
        <option value="">Select Brand</option>
        <?php foreach ($brands as $brand): ?>
            <option value="<?php echo $brand['id']; ?>"><?php echo $brand['name']; ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <input type="text" name="model" placeholder="Car Model" required><br><br>
    <input type="number" name="year" placeholder="Year" required><br><br>
    <input type="number" step="0.01" name="price" placeholder="Price" required><br><br>
    <input type="file" name="image"><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <button type="submit" name="add_car">Add Car</button>
</form>

<p><?php echo $message; ?></p>
<a href="dashboard.php">Back to Dashboard</a>
