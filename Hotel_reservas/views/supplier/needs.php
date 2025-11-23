<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 5) { 
    header("Location: ../login.php"); 
    exit(); 
}
include "../../config/db.php";

// Obtener todas las necesidades del hotel
$supplies = $conn->query("
    SELECT s.*, u.name AS supplier_name 
    FROM supplies s 
    JOIN users u ON s.supplier_id = u.id 
    ORDER BY s.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Proveedores - Necesidades</title>
</head>
<body>
<div class="container">
    <h2>Necesidades / Ofertas</h2>

    <!-- Mensajes -->
    <?php if(isset($_SESSION['success'])): ?>
        <p style="color: #38bdf8; font-weight:bold;"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <p style="color: #ef4444; font-weight:bold;"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <?php while($s = $supplies->fetch_assoc()): ?>
    <div class="list-item">
        <strong><?= htmlspecialchars($s['name']) ?></strong><br>
        Cantidad requerida: <?= $s['quantity'] ?><br>
        Proveedor original: <?= htmlspecialchars($s['supplier_name']) ?><br>
        Estado: <?= htmlspecialchars($s['status']) ?><br><br>

        <!-- Formulario de oferta -->
        <form method="POST" action="../controllers/supplier_offer.php">
            <input type="hidden" name="supply_id" value="<?= $s['id'] ?>">
            <input type="number" name="offer_quantity" placeholder="Cantidad a ofrecer" required>
            <input type="number" step="0.01" name="offer_price" placeholder="Precio por unidad" required>
            <input type="text" name="comments" placeholder="Comentarios opcionales">
            <button type="submit">Enviar Oferta</button>
        </form>
    </div>
    <?php endwhile; ?>

    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
