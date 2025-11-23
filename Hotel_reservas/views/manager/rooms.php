<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number ASC");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Habitaciones</title>
</head>
<body>
<div class="container">
    <h2>Gestionar Habitaciones</h2>

    <form method="POST" action="../../controllers/manager_rooms.php">
        <input type="hidden" name="action" value="create">
        <input type="number" name="room_number" placeholder="Número de habitación" required>
        <input type="text" name="room_type" placeholder="Tipo (Single / Double / Suite)" required>
        <input type="number" step="0.01" name="room_price" placeholder="Precio por noche" required>
        <button type="submit">Agregar Habitación</button>
    </form>

    <h3 style="margin-top:18px;">Listado</h3>
    <?php while($r = $rooms->fetch_assoc()): ?>
    <div class="list-item">
        <strong>Hab <?= $r['room_number'] ?> — <?= $r['room_type'] ?></strong><br>
        Precio: $<?= $r['room_price'] ?> — Disponible: <?= $r['is_available'] ? 'Sí' : 'No' ?>
        <div style="margin-top:8px;">
            <form style="display:inline-block;" method="POST" action="../../controllers/manager_rooms.php">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button type="submit"><?= $r['is_available'] ? 'Marcar No disponible' : 'Marcar Disponible' ?></button>
            </form>

            <form style="display:inline-block;" method="POST" action="../../controllers/manager_rooms.php">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button class="delete-btn" onclick="return confirm('Eliminar habitación?')">Eliminar</button>
            </form>
        </div>
    </div>
    <?php endwhile; ?>

    <a href="dashboard.php"><button>Volver</button></a>
</div>
</body>
</html>
