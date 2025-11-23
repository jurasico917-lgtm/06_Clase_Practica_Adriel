<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$rooms = $conn->query("SELECT * FROM rooms WHERE is_available = 1 ORDER BY room_number");
$clients = $conn->query("SELECT id, name, email FROM users WHERE role_id = 4 ORDER BY name");
$bookings = $conn->query("
SELECT b.id, u.name AS client, r.room_number, r.room_type, b.check_in_date, b.check_out_date
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN rooms r ON b.room_id = r.id
ORDER BY b.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Reservas - Recepcionista</title>
</head>
<body>
<div class="container">
    <h2>Reservar habitación para cliente</h2>

    <form method="POST" action="../../controllers/receptionist.php">
        <input type="hidden" name="action" value="create_booking">
        <label>Cliente:</label>
        <select name="user_id" required>
            <?php while($c = $clients->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name'] . " — " . $c['email']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Habitación disponible:</label>
        <select name="room_id" required>
            <?php while($r = $rooms->fetch_assoc()): ?>
            <option value="<?= $r['id'] ?>">Hab <?= $r['room_number'] ?> — <?= $r['room_type'] ?> — $<?= $r['room_price'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Check-in:</label>
        <input type="date" name="check_in" required>

        <label>Check-out:</label>
        <input type="date" name="check_out" required>

        <button type="submit">Crear Reserva</button>
    </form>

    <h3 style="margin-top:18px;">Reservas recientes</h3>
    <?php while($b = $bookings->fetch_assoc()): ?>
        <div class="list-item">
            <strong><?= htmlspecialchars($b['client']) ?></strong><br>
            Hab: <?= $b['room_number'] ?> (<?= $b['room_type'] ?>) — <?= $b['check_in_date'] ?> → <?= $b['check_out_date'] ?>
        </div>
    <?php endwhile; ?>

    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
