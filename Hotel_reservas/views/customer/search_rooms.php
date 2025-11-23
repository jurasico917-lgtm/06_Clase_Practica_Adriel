<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$available = $conn->query("SELECT * FROM rooms WHERE is_available = 1 ORDER BY room_number");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Buscar Habitaciones</title>
</head>
<body>
<div class="container">
    <h2>Habitaciones disponibles</h2>

    <?php while($r = $available->fetch_assoc()): ?>
    <div class="list-item">
        <strong>Hab <?= $r['room_number'] ?> - <?= $r['room_type'] ?></strong><br>
        Precio: $<?= $r['room_price'] ?><br>
        <form method="POST" action="../../controllers/customer.php" style="margin-top:8px;">
            <input type="hidden" name="action" value="book">
            <input type="hidden" name="room_id" value="<?= $r['id'] ?>">
            <label>Check-in</label><input type="date" name="check_in" required>
            <label>Check-out</label><input type="date" name="check_out" required>
            <button type="submit">Reservar</button>
        </form>
    </div>
    <?php endwhile; ?>

    <a href="my_bookings.php"><button>Mis Reservas</button></a>
    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
