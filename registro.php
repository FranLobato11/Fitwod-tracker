<?php
session_start();
require_once "conexion.php";


$db = $conexion ?? $conn ?? null;

$mensaje = "";
$tipoMensaje = "error"; // "exito" o "error"

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nombre === "" || $email === "" || $password === "") {
        $mensaje = "Por favor, completa todos los campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Introduce un correo electrónico válido.";
    } elseif (strlen($password) < 6) {
        $mensaje = "La contraseña debe tener al menos 6 caracteres.";
    } elseif (!$db) {
        $mensaje = "No se encontró la conexión a la base de datos en conexion.php.";
    } else {
        // Comprobar si el email ya existe en la tabla usuarios
        $stmtCheck = $db->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
        if ($stmtCheck) {
            $stmtCheck->bind_param("s", $email);
            $stmtCheck->execute();
            $stmtCheck->store_result();

            if ($stmtCheck->num_rows > 0) {
                $mensaje = "Ya existe una cuenta registrada con ese correo electrónico.";
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                // Ajusta el nombre de la columna de contraseña
                $stmtInsert = $db->prepare("INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)");
                if ($stmtInsert) {
                    $stmtInsert->bind_param("sss", $nombre, $email, $passwordHash);
                    if ($stmtInsert->execute()) {
                        $mensaje = "Cuenta creada correctamente. Ya puedes iniciar sesión.";
                        $tipoMensaje = "exito";
                    } else {
                        $mensaje = "Error al registrar el usuario: " . $stmtInsert->error;
                    }
                    $stmtInsert->close();
                } else {
                    $mensaje = "Error al preparar la consulta de registro: " . $db->error;
                }
            }
            $stmtCheck->close();
        } else {
            $mensaje = "Error al consultar los usuarios: " . $db->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - FitWOD Tracker</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <main class="auth-card">
        <span class="badge">CrossFit • WODs &amp; PRs</span>
        <h1>Crear cuenta en FitWOD Tracker</h1>
        <p class="subtitle">Registra tus marcas personales, WODs y progresos del box.</p>

        <?php if ($mensaje !== ""): ?>
            <p class="mensaje-estado <?= $tipoMensaje === "exito" ? "mensaje-exito" : "mensaje-error" ?>">
                <?= htmlspecialchars($mensaje) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input id="nombre" type="text" name="nombre" value="<?= htmlspecialchars($_POST["nombre"] ?? "") ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input id="email" type="email" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input id="password" type="password" name="password" required>
            </div>

            <button type="submit">Registrarse</button>
        </form>

        <p class="auth-footer">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </main>
</body>
</html>