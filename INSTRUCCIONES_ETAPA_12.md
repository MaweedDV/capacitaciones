# Etapa 12 — Historial: tabla, filtros y paginación

## Implementación
- Paginación real en SQL (`paginate`) con 10, 25, 50 o 100 cursos por página.
- Se conservan filtros, búsqueda, orden y cantidad al navegar entre páginas (`withQueryString`).
- Búsqueda de nombre de curso, institución, ciudad, nombre o RUT de participantes (`whereHas`).
- Filtros por estado de revisión, fechas incompletas y año de inicio.
- Orden por fechas recientes, antiguas o nombre de curso.
- Tabla más legible: nombre e institución agrupados, fechas en una columna, horas pedagógicas, participantes, PDF, estado y acciones Ver/Editar.
- Estilos locales de la vista; no se requieren librerías ni migraciones nuevas.

## Instalación
1. Respaldar código y base de datos.
2. Incorporar los archivos del ZIP.
3. Ejecutar `php artisan optimize:clear`.
4. Entrar a Administración > Historial y probar 10/25/50/100, filtros, búsquedas y navegación.
5. Verificar que los botones Ver/Editar mantienen datos del historial y que el total de cursos se conserva.

## Notas
La ordenación por recientes mantiene, como en la etapa anterior, las fechas de inicio nulas al principio para facilitar la revisión. El filtro por año considera la fecha de inicio normalizada; registros con esa fecha vacía se encuentran en «Fechas incompletas».
No se alteran los registros ya importados y no hay cambios de esquema.
