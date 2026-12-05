<?php
session_start();
require_once "conexion.php";

// Si ya hay sesión iniciada, ir directo al dashboard
if (isset($_SESSION["usuario_id"])) {
    header("Location: dashboard.php");
    exit;
}

// Compatibilidad por si en conexion.php la variable se llama $conexion o $conn
$db = $conexion ?? $conn ?? null;

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $mensaje = "Por favor, introduce tu email y contraseña.";
    } elseif (!$db) {
        $mensaje = "No se encontró la conexión a la base de datos en conexion.php.";
    } else {
        $stmt = $db->prepare("SELECT id, nombre, email, password_hash FROM usuarios WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $usuario = $resultado ? $resultado->fetch_assoc() : null;
            $stmt->close();

            if ($usuario && password_verify($password, $usuario["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["usuario_id"] = $usuario["id"];
                $_SESSION["usuario_nombre"] = $usuario["nombre"];
                $_SESSION["usuario_email"] = $usuario["email"];

                header("Location: dashboard.php");
                exit;
            } else {
                $mensaje = "Email o contraseña incorrectos.";
            }
        } else {
            $mensaje = "Error al consultar el usuario: " . $db->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - FitWOD Tracker</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <main class="auth-card">
        <span class="badge">CrossFit • WODs &amp; PRs</span>
        <h1>Iniciar sesión - FitWOD Tracker</h1>
        <p class="subtitle">Accede a tu panel de entrenamientos y marcas personales.</p>

        <?php if ($mensaje !== ""): ?>
            <p class="mensaje-estado mensaje-error"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email:</label>
                <input id="email" type="email" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input id="password" type="password" name="password" required>
            </div>

            <button type="submit">Entrar</button>
        </form>

        <p class="auth-footer">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </main>
</body>
</html>