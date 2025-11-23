<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) { header("Location: ../views/login.php"); exit(); }
include "../config/db.php";

$action = $_POST['action'] ?? '';
if ($action == 'book') {
    $user_id = $_SESSION['user_id'];
    $room_id = (int)$_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $booking_date = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, room_id, booking_date, check_in_date, check_out_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $user_id, $room_id, $booking_date, $check_in, $check_out);
    $stmt->execute();

    $conn->query("UPDATE rooms SET is_available = 0 WHERE id = $room_id");

    header("Location: ../views/customer/my_bookings.php");
    exit();
}

header("Location: ../views/customer/search_rooms.php");
exit();
