<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['toggle_id'])) {
    $id=(int)$_POST['toggle_id'];
    $q=$pdo->prepare("UPDATE pacientes SET estado = NOT estado WHERE id_paciente=?"); $q->execute([$id]);
    flash('Estado del paciente actualizado.'); header('Location: gestion_pacientes.php'); exit;
}
$search=trim($_GET['q']??'');
$sql="SELECT p.*, TIMESTAMPDIFF(YEAR,p.fecha_nacimiento,CURDATE()) AS edad FROM pacientes p";
$params=[];
if($search!==''){ $sql.=" WHERE p.nombre LIKE ? OR p.apellidos LIKE ? OR p.identificacion LIKE ? OR CAST(p.id_paciente AS CHAR) LIKE ?"; $like="%$search%"; $params=[$like,$like,$like,$like]; }
$sql.=" ORDER BY p.id_paciente";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $pacientes=$stmt->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Administración de pacientes | DLM</title><link rel="stylesheet" href="styles/styles.css"></head>
<body id="admin-pacientes" class="font-raleway"><header class="admin-header"><div class="admin-header-content"><div><h1>Clínica DLM</h1><p>Administración de pacientes</p></div><a class="btn-principal" href="dashboard.php">Volver al dashboard</a></div></header>
<main class="admin-main"><section class="patients-section"><?php show_flash(); ?><div class="patients-heading"><div><h2>Gestión de pacientes</h2><p>Registros almacenados en la base de datos.</p></div><span class="patients-count"><?=count($pacientes)?> pacientes</span></div>
<form class="patient-search" method="get"><label for="paciente">Buscar paciente:</label><input id="paciente" name="q" type="search" value="<?=h($search)?>" placeholder="Nombre, identificación o ID"><button class="btn-principal">Buscar</button></form>
<div class="table-container"><table class="patients-table"><thead><tr><th>ID</th><th>Identificación</th><th>Nombre</th><th>Edad</th><th>Teléfono</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
<?php foreach($pacientes as $p): ?><tr><td><?=h($p['id_paciente'])?></td><td><?=h($p['identificacion'])?></td><td><?=h($p['nombre'].' '.$p['apellidos'])?></td><td><?=h($p['edad']??'—')?></td><td><?=h($p['telefono'])?></td><td><?= $p['estado']?'<span class="activo">Activo</span>':'<span class="inactivo">Inactivo</span>' ?></td><td><form method="post"><input type="hidden" name="toggle_id" value="<?=h($p['id_paciente'])?>"><button class="btnInCell" type="submit"><?= $p['estado']?'Desactivar':'Activar' ?></button></form></td></tr><?php endforeach; ?>
<?php if(!$pacientes): ?><tr><td colspan="7">No se encontraron pacientes.</td></tr><?php endif; ?></tbody></table></div></section></main><footer><p>Clínica DLM &copy; 2026</p></footer></body></html>
