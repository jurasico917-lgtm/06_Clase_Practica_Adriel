<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) { header("Location: ../views/login.php"); exit(); }
include "../config/db.php";

$action = $_POST['action'] ?? '';

if ($action == 'create') {
    $room_number = (int)$_POST['room_number'];
    $room_type = $_POST['room_type'];
    $room_price = (float)$_POST['room_price'];

    $stmt = $conn->prepare("INSERT INTO rooms (room_number, room_type, room_price) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $room_number, $room_type, $room_price);
    $stmt->execute();
    header("Location: ../views/manager/rooms.php");
    exit();
}

if ($action == 'toggle') {
    $id = (int)$_POST['id'];
    // obtener estado actual
    $res = $conn->query("SELECT is_available FROM rooms WHERE id = $id");
    $row = $res->fetch_assoc();
    $new = $row['is_available'] ? 0 : 1;
    $conn->query("UPDATE rooms SET is_available = $new WHERE id = $id");
    header("Location: ../views/manager/rooms.php");
    exit();
}

if ($action == 'delete') {
    $id = (int)$_POST['id'];
    $conn->query("DELETE FROM rooms WHERE id = $id");
    header("Location: ../views/manager/rooms.php");
    exit();
}

header("Location: ../views/manager/rooms.php");
exit();
