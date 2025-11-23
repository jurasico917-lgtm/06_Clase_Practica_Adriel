<?php
session_start();
include "../config/db.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id, name, password, role_id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 1) {
    $u = $res->fetch_assoc();
    if (password_verify($password, $u['password'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['name'] = $u['name'];
        $_SESSION['role_id'] = $u['role_id'];

        switch ($u['role_id']) {
            case 1: header("Location: ../views/admin/dashboard.php"); break;
            case 2: header("Location: ../views/manager/dashboard.php"); break;
            case 3: header("Location: ../views/receptionist/bookings.php"); break;
            case 4: header("Location: ../views/customer/search_rooms.php"); break;
            case 5: header("Location: ../views/supplier/needs.php"); break;
            default: header("Location: ../views/login.php"); break;
        }
        exit();
    }
}

$_SESSION['error'] = "Correo o contraseña incorrectos.";
header("Location: ../views/login.php");
exit();
