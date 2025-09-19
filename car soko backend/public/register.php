<?php
require_once '../config/db.php';

$message = '';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert user into database
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $hashed_password, $phone])) {
        $message = "Registration successful! You can now <a href='login.php'>login</a>.";
    } else {
        $message = "Registration failed. Email may already exist.";
    }
}
?>

<h2>User Registration</h2>
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="text" name="phone" placeholder="Phone"><br><br>
    <button type="submit" name="register">Register</button>
</form>

<p><?php echo $message; ?></p>
