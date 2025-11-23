<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 5) {
    header("Location: ../views/login.php");
    exit();
}

include "../config/db.php";

// Validar datos POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $supply_id = (int)$_POST['supply_id'];
    $supplier_id = (int)$_SESSION['user_id']; // proveedor logueado
    $quantity = (int)$_POST['offer_quantity'];
    $price = (float)$_POST['offer_price'];
    $comments = htmlspecialchars($_POST['comments']);

    // Insertar oferta en la tabla offers
    $stmt = $conn->prepare("INSERT INTO offers (supply_id, supplier_id, quantity, price, comments) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiids", $supply_id, $supplier_id, $quantity, $price, $comments);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Oferta enviada correctamente.";
    } else {
        $_SESSION['error'] = "Error al enviar la oferta.";
    }
    $stmt->close();
}

header("Location: ../views/supplier/needs.php");
exit();
?>
