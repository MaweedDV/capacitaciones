# Campana de notificaciones del funcionario

La campana del encabezado, junto al menú de perfil, ahora muestra las 5 notificaciones más recientes del funcionario autenticado, el contador de notificaciones sin leer, el texto y la fecha de cada aviso, y la acción **Marcar como leída** para cada aviso pendiente. El enlace **Ver todas** abre el historial de notificaciones que ya existe.

Se eliminaron los mensajes de demostración en inglés. Los avisos se obtienen de la tabla `notifications` de Laravel y se consultan exclusivamente para el usuario autenticado; el administrador no ve la campana del funcionario, porque todavía no existe un flujo de notificaciones administrativas.

## Aplicación

Si actualizas solo este cambio, reemplaza `resources/views/layouts/common/notifications_header.blade.php` y ejecuta `php artisan view:clear` (o `php artisan optimize:clear`). No requiere nuevas migraciones, siempre que ya hayas aplicado las migraciones de la Etapa 7.

## Comprobación manual

1. Accede con un funcionario y verifica que la campana está junto al perfil.
2. Aprueba o rechaza una postulación desde el administrador y vuelve a entrar como funcionario.
3. La campana debe mostrar la notificación y el contador debe aumentar.
4. Pulsa **Marcar como leída** y verifica que el contador disminuye.
5. Pulsa **Ver todas** para acceder al historial.
6. Comprueba que otro funcionario no puede consultar ni marcar los avisos del primero.

Esta integración carga las notificaciones al renderizar la página; el contador se actualiza al navegar o recargar. No incluye actualización en tiempo real mediante WebSockets ni sondeos periódicos.
