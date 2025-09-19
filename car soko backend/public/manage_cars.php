<?php
require_once '../config/db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Delete the car
    $stmt = $conn->prepare("DELETE FROM cars WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_cars.php");
}

// Fetch all cars with brand names
$cars = $conn->query("SELECT cars.*, brands.name AS brand_name FROM cars JOIN brands ON cars.brand_id = brands.id")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manage Cars</h2>
<a href="add_car.php">Add New Car</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Brand</th>
        <th>Model</th>
        <th>Year</th>
        <th>Price</th>
        <th>Image</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($cars as $car): ?>
        <tr>
            <td><?php echo $car['id']; ?></td>
            <td><?php echo $car['brand_name']; ?></td>
            <td><?php echo $car['model']; ?></td>
            <td><?php echo $car['year']; ?></td>
            <td><?php echo $car['price']; ?></td>
            <td>
                <?php if ($car['image']): ?>
                    <img src="../uploads/cars/<?php echo $car['image']; ?>" width="80">
                <?php endif; ?>
            </td>
            <td><?php echo $car['status']; ?></td>
            <td>
                <a href="edit_car.php?id=<?php echo $car['id']; ?>">Edit</a> |
                <a href="manage_cars.php?delete=<?php echo $car['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<a href="dashboard.php">Back to Dashboard</a>
