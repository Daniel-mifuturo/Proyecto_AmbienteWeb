USE clinica_dlm;
SELECT * FROM usuarios;
SELECT * FROM pacientes ORDER BY id_paciente;
SELECT * FROM servicios ORDER BY nombre;
SELECT c.id_cita, CONCAT(p.nombre,' ',p.apellidos) AS paciente,
       s.nombre AS servicio, c.fecha_hora, c.estado,
       u.nombre_usuario AS usuario_registra
FROM citas c
JOIN pacientes p ON p.id_paciente=c.id_paciente
JOIN servicios s ON s.id_servicio=c.id_servicio
JOIN usuarios u ON u.id_usuario=c.id_usuario_registra
ORDER BY c.fecha_hora;
SELECT estado, COUNT(*) AS total FROM citas GROUP BY estado;
