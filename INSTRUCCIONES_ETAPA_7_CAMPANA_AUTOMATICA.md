# Etapa 7: actualización automática de la campana

## Cambios
- Actualización cada 15 segundos mientras la pestaña esté visible, y al volver a ella.
- Nuevo GET `/funcionario/notificaciones/resumen`, protegido por autenticación y rol funcionario.
- Respuesta JSON con contador y HTML del menú renderizado por Blade.
- Marcar como leída con AJAX y alternativa de envío tradicional.
- No requiere WebSockets, cron, colas ni migraciones adicionales.

## Instalación
1. Respaldar el proyecto y sustituir los archivos modificados del ZIP.
2. Ejecutar `php artisan optimize:clear`.
3. Iniciar sesión con un funcionario, abrir herramientas de red del navegador y confirmar solicitudes a `/funcionario/notificaciones/resumen` cada 15 s.
4. Aprobar una postulación desde otra sesión de administrador y comprobar la actualización automática en el encabezado del funcionario.
5. Marcar aviso como leído y confirmar decremento del contador sin recarga.

## Consideraciones
- El sistema hace una petición por usuario activo cada 15 segundos. Ajustar el intervalo si existe una cantidad grande de sesiones concurrentes.
- Se requiere la migración de notificaciones de la etapa 7 aplicada previamente.
- No se incorpora la etapa 8 en este paquete.
