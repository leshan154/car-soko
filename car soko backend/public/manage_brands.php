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
    
    // Delete the brand
    $stmt = $conn->prepare("DELETE FROM brands WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_brands.php");
}

// Fetch all brands
$brands = $conn->query("SELECT * FROM brands")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manage Brands</h2>
<a href="add_brand.php">Add New Brand</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Logo</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($brands as $brand): ?>
        <tr>
            <td><?php echo $brand['id']; ?></td>
            <td><?php echo $brand['name']; ?></td>
            <td>
                <?php if ($brand['logo']): ?>
                    <img src="../uploads/brands/<?php echo $brand['logo']; ?>" width="80">
                <?php endif; ?>
            </td>
            <td>
                <a href="edit_brand.php?id=<?php echo $brand['id']; ?>">Edit</a> |
                <a href="manage_brands.php?delete=<?php echo $brand['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<a href="dashboard.php">Back to Dashboard</a>
