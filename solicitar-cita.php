<?php
require_once __DIR__ . '/includes/bootstrap.php';
$error=''; $ok=false;
$servicios=$pdo->query("SELECT id_servicio,nombre FROM servicios WHERE estado=1 ORDER BY nombre")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $ident=trim($_POST['identificacion']??''); $nombre=trim($_POST['nombre']??''); $apellidos=trim($_POST['apellidos']??'');
  $telefono=trim($_POST['telefono']??''); $email=trim($_POST['email']??''); $direccion=trim($_POST['direccion']??'');
  $servicio=(int)($_POST['id_servicio']??0); $fecha=trim($_POST['fechaHora']??''); $motivo=trim($_POST['consulta']??'');
  if(!$ident||!$nombre||!$apellidos||!$telefono||!$servicio||!$fecha) $error='Complete los campos obligatorios.';
  elseif(strtotime($fecha)===false || strtotime($fecha)<time()) $error='Seleccione una fecha y hora futura.';
  else {
    try {
      $pdo->beginTransaction();
      $find=$pdo->prepare("SELECT id_paciente FROM pacientes WHERE identificacion=?"); $find->execute([$ident]); $patient=$find->fetchColumn();
      if($patient){
        $patientId=(int)$patient;
        $upd=$pdo->prepare("UPDATE pacientes SET nombre=?,apellidos=?,telefono=?,correo=?,direccion=?,estado=1 WHERE id_paciente=?");
        $upd->execute([$nombre,$apellidos,$telefono,$email?:null,$direccion?:null,$patientId]);
      } else {
        $ins=$pdo->prepare("INSERT INTO pacientes (identificacion,nombre,apellidos,telefono,correo,direccion) VALUES (?,?,?,?,?,?)");
        $ins->execute([$ident,$nombre,$apellidos,$telefono,$email?:null,$direccion?:null]); $patientId=(int)$pdo->lastInsertId();
      }
      // Las solicitudes públicas se registran bajo la cuenta administradora inicial (id_usuario=1).
      $insCita=$pdo->prepare("INSERT INTO citas (id_paciente,id_servicio,id_usuario_registra,fecha_hora,motivo,estado) VALUES (?,?,1,?,?, 'PENDIENTE')");
      $insCita->execute([$patientId,$servicio,str_replace('T',' ',$fecha).':00',$motivo?:'Solicitud desde formulario web']);
      $pdo->commit(); $ok=true;
    } catch(Throwable $e){ if($pdo->inTransaction())$pdo->rollBack(); $error='No fue posible registrar la solicitud. Verifique los datos e inténtelo nuevamente.'; }
  }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Solicitar cita | Clínica DLM</title><link rel="stylesheet" href="styles/styles.css"></head><body id="public-appointment">
<main class="appointment-page">
<h1>Solicitud de cita</h1>
<p>Complete sus datos para solicitar una cita. El personal de la clínica confirmará la disponibilidad.</p>
<?php if($ok): ?>
<section class="appointment-success" role="status" aria-live="polite">
    <div class="appointment-success-icon" aria-hidden="true">✓</div>
    <h2>¡Solicitud recibida correctamente!</h2>
    <p>Gracias por contactar con Clínica DLM. Hemos registrado los datos de su solicitud de cita.</p>
    <p class="success-note">Su cita se encuentra <strong>pendiente de aprobación</strong>. Nuestro personal se pondrá en contacto con usted para confirmar la disponibilidad.</p>
    <a class="btn-principal" href="inicio.html">Volver al sitio</a>
</section>
<?php else: ?><?php if($error): ?><div class="db-alert error"><?=h($error)?></div><?php endif; ?>
<form method="post" class="contact-db-form">
<label>Identificación *</label><input name="identificacion" required maxlength="30" value="<?=h($_POST['identificacion']??'')?>">
<label>Nombre *</label><input name="nombre" required maxlength="80" value="<?=h($_POST['nombre']??'')?>">
<label>Apellidos *</label><input name="apellidos" required maxlength="120" value="<?=h($_POST['apellidos']??'')?>">
<label>Teléfono *</label><input name="telefono" required maxlength="25" value="<?=h($_POST['telefono']??'')?>">
<label>Correo</label><input type="email" name="email" value="<?=h($_POST['email']??'')?>">
<label>Dirección</label><input name="direccion" maxlength="255" value="<?=h($_POST['direccion']??'')?>">
<label>Servicio *</label><select name="id_servicio" required><option value="">Seleccione un servicio</option><?php foreach($servicios as $s): ?><option value="<?=$s['id_servicio']?>"><?=h($s['nombre'])?></option><?php endforeach; ?></select>
<label>Fecha y hora solicitadas *</label><input type="datetime-local" name="fechaHora" required value="<?=h($_POST['fechaHora']??'')?>">
<label>Motivo o consulta</label><textarea name="consulta" maxlength="255"><?=h($_POST['consulta']??'')?></textarea>
<button type="submit" class="btn-principal">Enviar solicitud</button></form><?php endif; ?>
<p class="appointment-back"><a href="inicio.html">Regresar al inicio</a></p>
</main></body></html>
