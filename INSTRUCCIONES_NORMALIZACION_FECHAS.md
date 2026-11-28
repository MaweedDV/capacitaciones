# Corrección de fechas del historial histórico

En el Excel las fechas pueden estar en formato numérico de serie (por ejemplo, `39521`). La tabla `historial_cursos` mantiene deliberadamente cuatro columnas: `fecha_inicio` y `fecha_termino` tipo DATE para consultas, y `fecha_inicio_original` y `fecha_termino_original` tipo VARCHAR como respaldo del valor bruto. No borrar ni cambiar las columnas originales.

1. Respaldar la base de datos e incorporar el proyecto.
2. Ejecutar `php artisan optimize:clear`.
3. Ejecutar `php artisan historial:normalizar-fechas` (simulación). Revisar los recuentos y las diferencias.
4. Si la simulación es correcta: `php artisan historial:normalizar-fechas --aplicar`.
5. Revisar la pantalla de historial: inicio y término deben verse `dd/mm/aaaa`.

El comando solo rellena fechas SQL nulas cuando el valor original es convertible. No sobrescribe fechas ya guardadas, no elimina cursos ni participaciones y no fusiona duplicados. Si las fechas SQL aparecen numéricas en el gestor MySQL, comprobar que se está visualizando realmente `historial_cursos.fecha_inicio` y no `fecha_inicio_original`, y verificar el tipo de dato con `SHOW COLUMNS FROM historial_cursos;`.

Fecha 39521 corresponde a 14/03/2008; fecha 42475 a 15/04/2016 para libros con sistema de fechas Excel 1900, como el consolidado suministrado. Son fechas distintas, de modo que no se deben fusionar cursos solo por este motivo.
