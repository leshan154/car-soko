<?php
require_once '../config/db.php';

function addCar($brand_id, $model, $year, $price, $image, $description) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO cars (brand_id, model, year, price, image, description) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$brand_id, $model, $year, $price, $image, $description]);
}

function getCars() {
    global $conn;
    $stmt = $conn->query("SELECT cars.*, brands.name AS brand_name FROM cars JOIN brands ON cars.brand_id = brands.id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
