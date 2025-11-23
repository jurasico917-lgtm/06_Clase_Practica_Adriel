<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Admin</title>
</head>
<body>
<div class="container">
    <h2>Panel del Administrador</h2>
    <a href="../../controllers/manage_users.php"><button>Administrar Usuarios</button></a>
    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
