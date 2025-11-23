<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) { header("Location: ../views/login.php"); exit(); }
include "../config/db.php";

$action = $_POST['action'] ?? '';
if ($action == 'create_booking') {
    $user_id = (int)$_POST['user_id'];
    $room_id = (int)$_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $booking_date = date('Y-m-d');

    // Insertar reserva
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, booking_date, check_in_date, check_out_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $user_id, $room_id, $booking_date, $check_in, $check_out);
    $stmt->execute();

    // Marcar habitación no disponible
    $conn->query("UPDATE rooms SET is_available = 0 WHERE id = $room_id");

    header("Location: ../views/receptionist/bookings.php");
    exit();
}

header("Location: ../views/receptionist/bookings.php");
exit();
