<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) { header("Location: ../login.php"); exit(); }
include "../../config/db.php";

$user_id = $_SESSION['user_id'];
$bookings = $conn->query("
SELECT b.id, r.room_number, r.room_type, b.check_in_date, b.check_out_date
FROM bookings b
JOIN rooms r ON b.room_id = r.id
WHERE b.user_id = $user_id
ORDER BY b.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Mis Reservas</title>
</head>
<body>
<div class="container">
    <h2>Mis Reservas</h2>

    <?php while($b = $bookings->fetch_assoc()): ?>
        <div class="list-item">
            <strong>Hab <?= $b['room_number'] ?> — <?= $b['room_type'] ?></strong><br>
            <?= $b['check_in_date'] ?> → <?= $b['check_out_date'] ?>
        </div>
    <?php endwhile; ?>

    <a href="search_rooms.php"><button>Buscar más</button></a>
    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
