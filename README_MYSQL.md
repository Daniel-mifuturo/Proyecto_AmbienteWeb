# Clínica Odontológica DLM — integración MySQL

## Requisitos
- XAMPP (Apache y MySQL) o un entorno equivalente.
- PHP 8+ con extensión PDO MySQL.
- MySQL Workbench para ejecutar y revisar el script.

## 1. Importar la base de datos en MySQL Workbench
1. Inicie MySQL desde XAMPP.
2. Abra MySQL Workbench y conéctese a su instancia local.
3. Abra `sql/clinica_dlm.sql`.
4. Ejecute el script completo (icono del rayo).
5. Actualice Schemas; debe aparecer `clinica_dlm`.

**Advertencia:** el script elimina y vuelve a crear las cuatro tablas para facilitar pruebas. No lo ejecute sobre una base con datos que quiera conservar.

## 2. Configurar conexión
Abra `config/database.php` y ajuste:
- `$host`: normalmente `127.0.0.1`
- `$db`: `clinica_dlm`
- `$user`: normalmente `root` en XAMPP
- `$pass`: contraseña configurada en MySQL (vacía por defecto en XAMPP).

## 3. Ejecutar el sitio
1. Copie la carpeta `Proyecto_AmbienteWeb_Con_MySQL` dentro de `C:/xampp/htdocs/` (Windows) o `/opt/lampp/htdocs/` (Linux XAMPP).
2. Inicie Apache y MySQL.
3. Abra `http://localhost/Proyecto_AmbienteWeb_Con_MySQL/inicio.html`.
4. Acceso administrativo: `http://localhost/Proyecto_AmbienteWeb_Con_MySQL/login.php`.

No abra los PHP haciendo doble clic: deben ejecutarse desde Apache.

## 4. Usuarios de prueba
Los tres usuarios tienen la misma contraseña de demostración: `admin123`.

| Usuario | Correo | Rol | Contraseña |
|---|---|---|---|
| admin | admin@dlmclinic.com | ADMINISTRADOR | admin123 |
| recepcion | recepcion@dlmclinic.com | RECEPCIONISTA | admin123 |
| odontologo | odontologo@dlmclinic.com | ODONTOLOGO | admin123 |

## 5. Pruebas sugeridas
- Inicie sesión con `admin`.
- Revise el dashboard: los totales y próximas citas se consultan desde MySQL.
- Entre a Gestión de pacientes: busque por nombre o identificación y active/desactive un paciente.
- Entre a Gestión de citas: apruebe, reprograme o cancele citas.
- Desde el sitio público abra Solicitar cita, registre un paciente de prueba y envíe una solicitud. Debe aparecer como PENDIENTE en gestión de citas.
- Compruebe los datos en Workbench con:
  - `SELECT * FROM usuarios;`
  - `SELECT * FROM pacientes;`
  - `SELECT * FROM servicios;`
  - `SELECT * FROM citas;`

## Notas técnicas y alcance
- La aplicación usa PDO y consultas preparadas para interactuar con MySQL.
- Las contraseñas se almacenan como hash mediante `password_hash` y se verifican con `password_verify`.
- La tabla `citas` utiliza las FK definidas en el diagrama: paciente, servicio y usuario que registra.
- Las solicitudes web públicas se registran con `id_usuario_registra = 1`, correspondiente al usuario administrador inicial. En una versión de producción conviene crear un usuario de sistema específico.
- El modelo actual no contiene tabla de mensajes de contacto, ni asignación de odontólogo por cita; se mantiene el modelo relacional de cuatro entidades aprobado para el proyecto.
- El acceso usa sesión PHP. Antes de publicar en Internet deben añadirse HTTPS, protección CSRF, limitación de intentos de inicio de sesión y gestión más granular de roles.
- Los registros y credenciales son exclusivamente de demostración. Cambie las contraseñas antes de cualquier despliegue real.
