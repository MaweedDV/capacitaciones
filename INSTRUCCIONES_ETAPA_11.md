# Etapa 11 – Edición del historial y revisión de fechas

## Qué incluye
- Edición administrativa de cursos históricos: nombre, tipo, institución, ciudad, horas pedagógicas, valores, fechas y observaciones.
- Modo de fechas **días corridos** o **jornadas individuales** con calendario nativo del navegador.
- Filtro para encontrar cursos con fecha de inicio o fin sin normalizar.
- Edición de nombres y direcciones de participantes y alta de participantes históricos (con control de duplicado por RUT normalizado).
- Bitácora de las modificaciones realizadas por el administrador; registra usuario, fecha, motivo y antes/después.
- Registro de la incorporación o reemplazo de PDF en la bitácora.

## Instalación sobre etapa 10
1. RESPALDAR la base de datos MySQL y los archivos de la versión instalada.
2. Copiar los archivos del proyecto actualizado (mantener el .env propio y storage).
3. Ejecutar:
   ```powershell
   php artisan migrate
   php artisan optimize:clear
   ```
4. Ir a **Administración > Historial** y seleccionar **Fechas por corregir**.
5. Editar uno de los 23 casos (por ejemplo ID 18 o ID 33), comprobar valores originales y guardarlo con motivo.
6. Verificar que la ficha muestre fechas y jornadas correctas y que la bitácora registre el cambio.

## Seguridad e integridad
- No ejecutar `migrate:fresh` ni volver a importar todo el Excel.
- Los datos de origen `fecha_inicio_original` y `fecha_termino_original` permanecen intactos al editar fechas.
- Las jornadas individuales se almacenan como lista JSON ordenada; `fecha_inicio` / `fecha_termino` contienen la mínima/máxima jornada.
- El filtro de revisión de fechas muestra registros NULL; el estado de revisión es un segundo filtro independiente.
- No se fusionan automáticamente cursos duplicados ni se reescriben datos históricamente ambiguos.
- El módulo está en rutas existentes con `auth` y `role:admin`.
- No hay cambios en las postulaciones o cursos publicados.
- El historial de correcciones no implica revisión del RUT chileno: el alta valida formato básico y duplicación local, no dígito verificador.

## Pruebas por realizar en Laragon
- `php artisan migrate` con MySQL.
- Editar el curso ID 18 con fecha 24/09/2008–25/09/2008 (solo si coincide con el consolidado).
- Editar ID 33 en modo de jornadas individuales (10, 15, 22/12/2008, si coinciden con fuente).
- Comprobar autorización y controles de validación; editar participantes y adjuntar PDF.
- Verificar que recargar el formulario conserve las jornadas y que registrar un cambio agregue un renglón a la bitácora.

Las pruebas de sintaxis PHP pasaron, pero no se ejecutaron migraciones ni pruebas integradas con base de datos en este entorno.
