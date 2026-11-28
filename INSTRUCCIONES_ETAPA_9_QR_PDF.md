# Etapa 9 – Asistencia QR y documentos PDF

## Instalación

1. Respalde archivos y base de datos y sustituya el proyecto con esta versión.
2. Ejecute `php artisan migrate` y `php artisan optimize:clear`. No necesita `migrate:fresh`.
3. Inicie sesión como administrador y abra Capacitaciones > QR, o Resultados > Participantes > Mostrar QR. Proyecte el código durante el curso.
4. Ponga la capacitación en estado «En ejecución» dentro de sus fechas. El funcionario aprobado escanea el QR, inicia sesión si es necesario (la redirección al QR se conserva), y pulsa Confirmar mi asistencia. Los duplicados no se contabilizan dos veces.
5. El administrador puede renovar el QR, invalidando enlaces antiguos.
6. En Crear/Editar capacitación se aceptan los PDFs de Programa, Detalle de cupos y Decreto tramitado (10 MB máximo por archivo). En Editar se ven enlaces a los vigentes y subir uno nuevo reemplaza el anterior. En la ficha de detalle del funcionario se ven los PDF disponibles.

## Seguridad / notas

- Cada capacitación mantiene un token UUID único; el QR no sustituye el inicio de sesión ni la aprobación de la postulación. El registro se realiza por POST con CSRF, no por GET.
- La asistencia QR solo funciona si el curso está en ejecución y la fecha actual cae entre inicio y término (inclusive). La prueba debe hacerse con fechas compatibles.
- Los nuevos PDF se guardan en almacenamiento privado de Laravel. Los adjuntos anteriores que ya estaban en disco público siguen funcionando a través de la ruta autenticada; si se requiere privacidad de los archivos antiguos, se recomienda moverlos al disco local y retirar las copias públicas.
- Un QR físico o su enlace puede compartirse y permite registrar asistencia remotamente a una persona autorizada. Para validación presencial estricta se necesitarían medidas adicionales como QR rotativo, validación de ubicación o supervisión.
- El QR se representa mediante JavaScript incluido localmente en el proyecto, sin servicios externos.
- Los archivos deben ser PDF y no se exponen como directorios públicos en esta versión.

## Pruebas recomendadas

- Funcionario aprobado, no aprobado, curso fuera de fechas, curso cancelado y QR renovado.
- Doble envío del formulario; autenticación al abrir enlace QR desde navegador sin sesión.
- Guardar y reemplazar cada PDF; abrir documentos desde detalles y desde edición.
- Comprobar CSRF, roles y permisos en una instalación real con PHP 8.2 y MySQL.
