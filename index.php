<?php
session_start();

$visitas = "visitas";
$mes = time() + 2592000;

if (!isset($_COOKIE[$visitas])) {
    setcookie($visitas, 1, $mes, "/");
    $total = 1;
} else {
    $total = intval($_COOKIE[$visitas]) + 1;
    setcookie($visitas, $total, $mes, "/");
}

if (isset($_SESSION['user'])) {
    header("Location: panell.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Inicio</title>
</head>
<body>
    <h1>Bienvenido</h1>

    <p>Página pública.</p>

    <p><a href="login.php">Login</a></p>

    <?php if ($total == 1): ?>
        <p>Primera vez que entras.</p>
    <?php endif; ?>

    <p>Visitas: <?php echo $total; ?></p>
</body>
</html>