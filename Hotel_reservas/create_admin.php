<?php
// create_admin.php
// Crear administrador inicial automáticamente

require_once "config/db.php";

// Datos del administrador por defecto
$name = "admin";
$email = "admin@hotel.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role_id = 1; // Administrator

// Verificar si ya existe un admin
$check = $conn->query("SELECT * FROM users WHERE email='$email'");

if ($check->num_rows > 0) {
    echo "<h2>✔ El administrador ya existe. No se creó uno nuevo.</h2>";
    exit();
}

// Insertar el administrador
$sql = "INSERT INTO users (name, email, password, role_id)
        VALUES ('$name', '$email', '$password', $role_id)";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✔ Administrador creado con éxito</h2>";
    echo "<p><strong>Correo:</strong> admin@hotel.com</p>";
    echo "<p><strong>Contraseña:</strong> admin123</p>";
} else {
    echo "<h2>Error al crear el administrador: " . $conn->error . "</h2>";
}

$conn->close();
?>
