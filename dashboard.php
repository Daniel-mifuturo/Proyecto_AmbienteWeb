<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_login();
$totalPacientes=(int)$pdo->query("SELECT COUNT(*) FROM pacientes")->fetchColumn();
$totalCitas=(int)$pdo->query("SELECT COUNT(*) FROM citas")->fetchColumn();
$stmt=$pdo->query("SELECT c.fecha_hora,c.estado,c.motivo,p.nombre,p.apellidos,s.nombre AS servicio
 FROM citas c JOIN pacientes p ON p.id_paciente=c.id_paciente
 JOIN servicios s ON s.id_servicio=c.id_servicio
 WHERE c.fecha_hora >= NOW() AND c.estado <> 'CANCELADA' ORDER BY c.fecha_hora LIMIT 6");
$citas=$stmt->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Clínica DLM</title><link rel="stylesheet" href="styles/styles.css"></head>
<body id="dashboard" class="font-raleway">
<header class="dashboard-header"><div class="header-content"><div><h1>Clínica DLM</h1><p>Panel administrativo · <?=h($_SESSION['usuario']['nombre_usuario'])?> (<?=h($_SESSION['usuario']['rol'])?>)</p></div><a class="btn-principal" href="logout.php">Cerrar sesión</a></div></header>
<main class="dashboard-main"><?php show_flash(); ?>
<section class="dashboard-stats">
<div class="stat-card"><div class="stat-icon">👥</div><div><p>Total de pacientes</p><h2><?=$totalPacientes?></h2></div></div>
<div class="stat-card"><div class="stat-icon">📅</div><div><p>Total de citas</p><h2><?=$totalCitas?></h2></div></div></section>
<section class="appointments-section"><div class="section-heading"><div><h2>Próximas citas</h2><p>Información consultada directamente desde MySQL.</p></div><span class="appointments-count"><?=count($citas)?> próximas</span></div>
<div class="appointments-list">
<?php foreach($citas as $c): ?><div class="appointment-card"><div class="appointment-info"><strong><?=h($c['nombre'].' '.$c['apellidos'])?></strong><p><?=h($c['servicio'])?> · <?=h($c['estado'])?></p></div><div class="appointment-date"><span><?=date('d/m/Y',strtotime($c['fecha_hora']))?></span><strong><?=date('H:i',strtotime($c['fecha_hora']))?></strong></div></div>
<?php endforeach; if (!$citas): ?><p>No hay próximas citas registradas.</p><?php endif; ?>
</div><div class="dashboard-actions"><a class="btn-principal" href="gestion-citas.php">Gestión de citas</a><a class="btn-principal" href="gestion_pacientes.php">Gestión de pacientes</a><a class="btn-principal" href="inicio.html">Sitio público</a></div></section></main>
<footer><p>Clínica DLM &copy; 2026 - Todos los derechos reservados.</p></footer></body></html>
