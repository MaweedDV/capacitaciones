# Etapa 8 — Asistencia, resultados y certificados

## Requisitos
- Laravel y MySQL configurados como en la etapa 7.
- Migraciones anteriores ejecutadas.
- Disco `local` disponible y escritura habilitada en `storage/app`.

## Instalar
1. Respalda el proyecto y la base de datos.
2. Copia el código nuevo sobre el proyecto manteniendo tu `.env`.
3. Ejecuta `php artisan migrate`.
4. Ejecuta `php artisan optimize:clear`.
5. Inicia sesión como administrador y abre **Asistencia y resultados**.

No es necesario ejecutar `migrate:fresh`. Si decides usarlo en desarrollo, perderás los registros actuales.

## Flujo
1. El administrador aprueba una postulación en el módulo de postulaciones.
2. Cambia la capacitación a `en_ejecucion` en Gestión de capacitaciones.
3. En Asistencia y resultados, registra la asistencia de los funcionarios aprobados.
4. Cambia la capacitación a `finalizada`.
5. Registra aprobado, reprobado, no completó o pendiente. Solo aprobado con asistencia permite adjuntar certificado PDF.
6. El funcionario consulta el historial desde **Capacitaciones realizadas**; los certificados se descargan con comprobación de permisos.
7. El administrador puede exportar el listado de participantes, asistencia y resultados a CSV desde la ficha del curso.
8. La campana notifica cuando se actualiza el registro de participación.

Los archivos PDF se guardan en almacenamiento local privado (no en `storage/public`).

## Verificaciones manuales recomendadas
- No poder registrar asistencia de una postulación rechazada o pendiente.
- No poder definir resultados definitivos antes de finalizar la capacitación.
- No poder cargar PDFs distintos a PDF o de más de 5 MB.
- No permitir que otro funcionario descargue certificados ajenos.
- Confirmar funcionamiento con una capacitación con varios funcionarios aprobados.

## Pendientes
Pruebas de integración con base de datos real y validación de flujo en navegador. La asistencia implementada es un estado por funcionario, no una planilla de asistencia por sesión.
