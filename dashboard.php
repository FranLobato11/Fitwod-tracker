<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - FitWOD Tracker</title>
</head>
<body>
    <h1>Bienvenido/a, <?= htmlspecialchars($_SESSION["usuario_nombre"]) ?></h1>
    <p>Nivel actual: <strong><?= htmlspecialchars($_SESSION["usuario_nivel"]) ?></strong></p>

    <section>
        <h2>Panel principal (Incremento 1)</h2>
        <ul>
            <li>Marcas Personales (PRs) — <em>Próximos incrementos</em></li>
            <li>Registro de WODs — <em>Próximos incrementos</em></li>
            <li>Calendario semanal — <em>Próximos incrementos</em></li>
        </ul>
    </section>

    <p><a href="logout.php">Cerrar sesión</a></p>
</body>
</html>