<?php
require_once '../config/db.php';

function addBrand($name, $logo) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO brands (name, logo) VALUES (?, ?)");
    return $stmt->execute([$name, $logo]);
}

function getBrands() {
    global $conn;
    $stmt = $conn->query("SELECT * FROM brands");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
