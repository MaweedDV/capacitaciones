# Etapa 7 — Avisos internos y seguimiento de capacitaciones

## Instalación
1. Respaldar el proyecto y la base de datos.
2. Reemplazar el código y confirmar que `.env` mantiene la configuración local.
3. Ejecutar `php artisan migrate` para crear `notifications` y agregar los campos de seguimiento a `capacitacion`.
4. Ejecutar `php artisan optimize:clear`.
5. Probar desde un administrador y un funcionario.

## Pruebas recomendadas
- Crear solicitud pendiente, aprobarla y verificar la notificación interna del funcionario.
- Rechazar otra solicitud con motivo y comprobar el aviso.
- Marcar una notificación como leída.
- Modificar una capacitación programada a en ejecución, y posteriormente a finalizada.
- Comprobar que un funcionario aprobado reciba un aviso al cambiar el estado.
- Cancelar una capacitación y verificar que ya no permita nuevas postulaciones.
- Verificar que el administrador no pueda aprobar nuevas solicitudes si la capacitación dejó de estar programada.
- Comprobar que una capacitación cancelada/finalizada no se pueda reabrir desde el formulario.

## Alcance
Los avisos se almacenan en base de datos, no se envían por correo. No se incorporan automáticamente certificados ni evaluaciones de asistencia.
Esta versión conserva las solicitudes ya aprobadas y rechazadas aunque se cancele una capacitación; el historial no se borra.
La interfaz incorpora formularios y listados; falta validar el flujo real con MySQL en la instalación del usuario.
