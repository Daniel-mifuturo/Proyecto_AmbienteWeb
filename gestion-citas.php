<?php
require_once __DIR__ . '/includes/bootstrap.php'; require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['id_cita']??0); $accion=$_POST['accion']??'';
    if($accion==='aprobar'){ $q=$pdo->prepare("UPDATE citas SET estado='APROBADA' WHERE id_cita=? AND estado='PENDIENTE'"); $q->execute([$id]); flash('Cita aprobada.'); }
    elseif($accion==='cancelar'){ $q=$pdo->prepare("UPDATE citas SET estado='CANCELADA' WHERE id_cita=? AND estado<>'COMPLETADA'"); $q->execute([$id]); flash('Cita cancelada.'); }
    elseif($accion==='reprogramar'){
        $fecha=$_POST['fecha_hora']??'';
        if($fecha){ $q=$pdo->prepare("UPDATE citas SET fecha_hora=?, estado='PENDIENTE' WHERE id_cita=?"); $q->execute([str_replace('T',' ',$fecha).':00',$id]); flash('Cita reprogramada.'); }
        else flash('Debe indicar una fecha y hora válida.','error');
    }
    header('Location: gestion-citas.php'); exit;
}
$q=$pdo->query("SELECT c.*,p.nombre,p.apellidos,s.nombre AS servicio FROM citas c JOIN pacientes p ON p.id_paciente=c.id_paciente JOIN servicios s ON s.id_servicio=c.id_servicio ORDER BY c.fecha_hora DESC");
$citas=$q->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Gestión de citas | DLM</title><link rel="stylesheet" href="styles/styles.css"></head>
<body id="admin-citas" class="font-raleway"><header class="citas-header"><div class="citas-header-content"><div><h1>Clínica DLM</h1><p>Gestión de citas de pacientes</p></div><a class="btn-principal" href="dashboard.php">Volver al dashboard</a></div></header>
<main class="citas-main"><section class="citas-section"><?php show_flash(); ?><div class="citas-heading"><div><h2>Administración de citas</h2><p>Consulta y administra las citas registradas en MySQL.</p></div><span class="citas-count"><?=count($citas)?> citas</span></div>
<div class="citas-table-container"><table class="citas-table"><thead><tr><th>Paciente</th><th>Fecha</th><th>Hora</th><th>Servicio</th><th>Estado</th><th>Administrar</th></tr></thead><tbody>
<?php foreach($citas as $c): ?><tr><td><?=h($c['nombre'].' '.$c['apellidos'])?></td><td><?=date('d/m/Y',strtotime($c['fecha_hora']))?></td><td><?=date('H:i',strtotime($c['fecha_hora']))?></td><td><?=h($c['servicio'])?></td><td><?=h($c['estado'])?></td><td class="td-administrar">
<?php if($c['estado']==='PENDIENTE'): ?><form method="post" class="inline-form"><input type="hidden" name="id_cita" value="<?=$c['id_cita']?>"><button name="accion" value="aprobar" class="btn-aprobar">Aprobar</button></form><?php endif; ?>
<?php if($c['estado']!=='CANCELADA' && $c['estado']!=='COMPLETADA'): ?><form method="post" class="inline-form"><input type="hidden" name="id_cita" value="<?=$c['id_cita']?>"><input type="datetime-local" name="fecha_hora" required aria-label="Nueva fecha y hora"><button name="accion" value="reprogramar" class="btn-reprogramar">Reprogramar</button></form><form method="post" class="inline-form" onsubmit="return confirm('¿Cancelar esta cita?')"><input type="hidden" name="id_cita" value="<?=$c['id_cita']?>"><button name="accion" value="cancelar" class="btn-cancelar">Cancelar</button></form><?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$citas): ?><tr><td colspan="6">No hay citas registradas.</td></tr><?php endif; ?></tbody></table></div></section></main><footer><p>Clínica DLM &copy; 2026</p></footer></body></html>
