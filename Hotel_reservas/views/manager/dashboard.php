<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../../css/style.css">
<title>Manager</title>
</head>
<body>
<div class="container">
    <h2>Panel del Gerente</h2>
    <a href="rooms.php"><button>Gestionar Habitaciones</button></a>
    <a href="../../logout.php"><button>Cerrar sesión</button></a>
</div>
</body>
</html>
