<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!empty($_SESSION['usuario'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login-userid'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE (nombre_usuario = ? OR correo = ?) AND estado = 1 LIMIT 1");
    $stmt->execute([$login, $login]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['contrasena_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id_usuario'=>(int)$user['id_usuario'],
            'nombre_usuario'=>$user['nombre_usuario'],
            'correo'=>$user['correo'],
            'rol'=>$user['rol']
        ];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Credenciales incorrectas o cuenta deshabilitada.';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Acceso personal | Clínica DLM</title><link rel="stylesheet" href="styles/styles.css"></head>
<body id="login" class="font-raleway"><main class="login-main"><section class="login-section">
<form method="post" id="login-form"><h2>Acceso del personal</h2>
<div class="input-box"><label for="login-userid">Usuario o correo:</label><input id="login-userid" name="login-userid" required autocomplete="username"></div>
<div class="input-box"><label for="login-password">Contraseña:</label><input id="login-password" name="password" type="password" required autocomplete="current-password"></div>
<?php if ($error): ?><p class="message-fail"><?=h($error)?></p><?php endif; ?>
<button class="btn-principal" type="submit">Iniciar sesión</button>
<p><a href="inicio.html" style="color: white;">Volver al sitio</a></p></form></section></main></body></html>