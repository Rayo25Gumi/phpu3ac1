<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$hora = date('d/m/Y H:i:s', $_SESSION['hora']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Panel</title>
</head>
<body>
    <h1>Zona privada</h1>

    <p>Hola, <?php echo $user; ?></p>
    <p>Entrada: <?php echo $hora; ?></p>

    <p><a href="logout.php">Cerrar sesión</a></p>
    <p><a href="index.php">Inicio</a></p>
</body>
</html>