<?php
session_start();

$error = "";

if (isset($_SESSION['user'])) {
    header("Location: panell.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    if ($user == 'admin' && $pass == 'daw') {
        $_SESSION['user'] = 'admin';
        $_SESSION['hora'] = time();

        header("Location: panell.php");
        exit;
    } else {
        $error = "Error usuario o contraseña incorrectos";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if ($error): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Usuario:
            <input type="text" name="user" required>
        </label><br><br>

        <label>Contraseña:
            <input type="password" name="pass" required>
        </label><br><br>

        <button type="submit">Entrar</button>
    </form>

    <p><a href="index.php">Volver</a></p>
</body>
</html>