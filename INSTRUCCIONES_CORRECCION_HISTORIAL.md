# Corrección puntual de importación histórica — filas 9 a 11

## Cambios

- El agrupamiento de cursos futuros utiliza nombre, fecha de inicio, ciudad e institución. No usa fecha de término porque en el consolidado se encontraron discrepancias entre filas del mismo curso.
- Si difiere una fecha de término, se conserva el valor de la primera fila y la fecha discrepante se registra en observaciones, sin modificar silenciosamente los datos de origen.
- La tabla administrativa de historial y la pantalla de detalle muestran las horas pedagógicas. Este dato permanece oculto en la ficha pública del funcionario según el requisito previo.
- Se incluye el comando para conciliar **únicamente** las filas 9-11 del Excel que se revisaron. No fusiona cursos libremente.

## Instalación

Reemplaza los archivos en tu instalación de Laravel. Haz respaldo de la base de datos antes de proceder.

```bash
php artisan optimize:clear
php artisan historial:conciliar-ejemplo
```

Si la simulación confirma que hay tres participaciones repartidas 2+1 y que corresponden al mismo curso, ejecuta:

```bash
php artisan historial:conciliar-ejemplo --aplicar
```

Vuelve a revisar el curso **Lo nuevo en Administración, Gestión Financiera y Control Municipal**; debería haber un solo curso y tres participantes. En detalle aparecerá una observación sobre la fecha de término distinta de la fila 10.

**No se necesitan migraciones ni `migrate:fresh`.** No vuelvas a cargar el consolidado para corregir estos tres registros; usa el comando de conciliación.

## Límites de la conciliación

- Si los datos fueron editados, las filas 9 a 11 no están como se esperan, existen documentos adjuntos al duplicado o hay otras diferencias, el comando **se detiene sin modificar registros**.
- No normaliza ni resuelve por sí solo la fecha discrepante. Debe verificarse la fuente institucional.
- Los cursos con nombre e inicio iguales pero correspondientes a distintas ediciones o grupos reales necesitarán revisión adicional, pues la fecha de término ya no forma parte de la clave.
