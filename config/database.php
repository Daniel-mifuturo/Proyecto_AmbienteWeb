
<?php
// Configuración de conexión MySQL para DLM Dental Clinic.

$host = '127.0.0.1';
$db   = 'clinica_dlm';
$user = 'dlm_user';
$pass = 'Dlm2026*Segura';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);

    exit(
        'No se pudo conectar con MySQL. ' .
        'Revisa la configuración de la base de datos. Detalle: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
    );
}
