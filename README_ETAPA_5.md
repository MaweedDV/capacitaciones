# Etapa 5: resolución de postulaciones

Se agregó aprobación/rechazo para el administrador, control transaccional de cupos, motivo obligatorio al rechazar, y registro de responsable/fecha. Se reemplazó la tabla ficticia de postulaciones finalizadas por registros reales. En Mis cursos el funcionario consulta las observaciones.

## Instalación

1. Respaldar la base de datos antes de actualizar código.
2. Actualizar los archivos del proyecto sin reemplazar el `.env` de la instalación.
3. Ejecutar `php artisan migrate` (no es necesario `migrate:fresh`).
4. Ejecutar `php artisan optimize:clear`.
5. Probar aprobación, rechazo, doble aprobación, cupo lleno y visibilidad del motivo de rechazo usando administrador y funcionario.

**Estados:** 0 pendiente, 1 aprobada, 2 rechazada. No se reabren resoluciones. Los cupos se consumen al aprobar. La verificación con base de datos real debe efectuarse en la instalación de desarrollo.
