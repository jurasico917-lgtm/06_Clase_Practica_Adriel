<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../css/style.css">
<title>Iniciar Sesión</title>
</head>
<body>
<div class="container">
    <h2>Iniciar Sesión</h2>
    <p class="text-muted">Ingresa tus datos para continuar.</p>

    <form action="../controllers/auth.php" method="POST">
        <label>Correo</label>
        <input type="email" name="email" placeholder="ejemplo@correo.com" required>
        <label>Contraseña</label>
        <input type="password" name="password" placeholder="••••••••" required>
        <button type="submit">Entrar</button>
    </form>

    <?php if(isset($_SESSION["error"])): ?>
        <div style="color:#ffb3b3; margin-top:12px;"><?= $_SESSION["error"]; unset($_SESSION["error"]); ?></div>
    <?php endif; ?>
</div>
</body>
</html>
