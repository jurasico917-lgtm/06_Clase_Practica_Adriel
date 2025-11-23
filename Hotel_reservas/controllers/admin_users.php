<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) { header("Location: ../views/login.php"); exit(); }
include "../config/db.php";

$action = $_POST['action'] ?? '';
if ($action == 'create') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_id = (int)$_POST['role_id'];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email); $check->execute(); $check->store_result();
    if ($check->num_rows > 0) {
        $_SESSION['error'] = "El correo ya existe.";
        header("Location: ../controllers/manage_users.php");
        exit();
    }

    $ins = $conn->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
    $ins->bind_param("sssi", $name, $email, $password, $role_id);
    $ins->execute();
    header("Location: ../controllers/manage_users.php");
    exit();
}

if ($action == 'update') {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role_id = (int)$_POST['role_id'];
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $up = $conn->prepare("UPDATE users SET name=?, email=?, password=?, role_id=? WHERE id=?");
        $up->bind_param("sssii", $name, $email, $password, $role_id, $id);
    } else {
        $up = $conn->prepare("UPDATE users SET name=?, email=?, role_id=? WHERE id=?");
        $up->bind_param("ssii", $name, $email, $role_id, $id);
    }
    $up->execute();
    header("Location: ../controllers/admin/manage_users.php");
    exit();
}

if ($action == 'delete') {
    $id = (int)$_POST['id'];
    if ($id == $_SESSION['user_id']) { $_SESSION['error'] = "No puedes eliminar tu propia cuenta."; header("Location: ../views/admin/manage_users.php"); exit(); }
    $del = $conn->prepare("DELETE FROM users WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    header("Location: ../controllers/manage_users.php");
    exit();
}

header("Location: ../controllers/manage_users.php");
exit();
