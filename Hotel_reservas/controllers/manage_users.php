<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) { 
    header("Location: ../login.php"); 
    exit(); 
}

include "../config/db.php";

// Obtener roles
$roles = $conn->query("SELECT * FROM roles");

// Obtener usuarios
$users = $conn->query("
SELECT users.id, users.name, users.email, roles.name AS role_name
FROM users
JOIN roles ON users.role_id = roles.id
ORDER BY users.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/style.css">
    <title>Administrar Usuarios</title>
</head>
<body>
<div class="container">
    <h2>Crear Usuario</h2>

    <form method="POST" action="../controllers/admin_users.php">
        <input type="hidden" name="action" value="create">
        <input type="text" name="name" placeholder="Nombre de usuario" required>
        <input type="email" name="email" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <label>Rol:</label>
        <select name="role_id" required>
            <?php while($r = $roles->fetch_assoc()): ?>
                <option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Crear Usuario</button>
    </form>

    <br><br>
    <h2>Usuarios Existentes</h2>

    <?php while($u = $users->fetch_assoc()): ?>
    <div class="list-item">
        <strong><?= htmlspecialchars($u['name']) ?></strong><br>
        Correo: <?= htmlspecialchars($u['email']) ?><br>
        Rol: <?= htmlspecialchars($u['role_name']) ?><br><br>

        <form method="POST" action="../controllers/admin_users.php" style="display:inline-block;">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $u['id'] ?>">
            <button class="delete-btn" onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">Eliminar</button>
        </form>
    </div>
    <?php endwhile; ?>

    <a href="../views/admin/dashboard.php"><button>Volver</button></a>
</div>
</body>
</html>
