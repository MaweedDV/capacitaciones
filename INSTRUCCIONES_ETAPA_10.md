# Etapa 10 — Consolidado histórico, fechas, evaluación y plazos con hora

## Base de trabajo
Versión local de la **Etapa 9** (ZIP). Se revisó también el repositorio público https://github.com/MaweedDV/capacitaciones, pero el entorno de edición no pudo descargar el repositorio; antes de mezclar cambios con tu rama de GitHub, compara las versiones.

## Instalación (Laravel 10, MySQL, PHP 8.2)
1. Respalda primero el proyecto y la base de datos.
2. Incorpora los archivos del ZIP o compara los cambios en Git.
3. Verifica en PHP las extensiones `zip`, `simplexml` y `mbstring` (`php -m`). La importación XLSX necesita las dos primeras; no requiere una biblioteca adicional de Composer.
4. En `.env` define `APP_TIMEZONE=America/Santiago` (el valor predeterminado de `config/app.php` también usa esa zona horaria).
5. Ejecuta:
   ```bash
   php artisan migrate
   php artisan optimize:clear
   ```
6. Inicia sesión como administrador y abre `/admin/historial` para subir el Excel. **No coloques el consolidado en el repositorio público ni en `public/`.**

## Historial importado
- Tablas nuevas: `historial_cursos` y `historial_participaciones`.
- Agrupación por nombre/fechas/ciudad/institución (normalizados) y vínculo de participantes por RUT; las importaciones repetidas no duplican participantes del mismo curso.
- Si el RUT coincide con una cuenta existente, guarda su `user_id`. Las personas que no tengan cuenta quedan registradas en el historial sin crearlas como usuarios.
- Fechas con formatos no interpretables quedan como texto original y fecha normalizada nula, para revisión manual.
- Se conservan antecedentes del Excel, incluyendo si figura certificado o asistencia. Esos valores históricos no generan certificados digitales automáticamente.
- En `/admin/historial/{id}` se pueden adjuntar posteriormente PDF de programa, detalle de cupos y decreto, conservados en almacenamiento privado.
- El importador espera las 19 columnas exactas del consolidado entregado, en `Hoja1`, de tamaño <=10 MB. Importar nuevamente no sobrescribe documentos PDF adjuntados.

## Cursos nuevos (no históricos)
- `tipoFechas`: `corridos` (desde/hasta), o `individuales` (fechas enumeradas, sin repetición). Almacena `fechas_individuales` en JSON.
- Cantidad de días calculada en el servidor. Fechas de inicio y término se derivan de la selección de días individuales.
- La validación QR respeta los días individuales.
- Inicio y término de postulación usan `datetime-local` y se guardan en `datetime`.
- La comparación de postulación usa `now()` (hora local configurada) y no `whereDate()`.
- En el detalle del funcionario ya no se muestran cupos ni horas pedagógicas. Los documentos PDF siguen visibles.

## Evaluación y certificado
- Encuesta de satisfacción por cuatro ítems (escala 1–5), disponible solo cuando el curso está finalizado y el funcionario fue aprobado.
- Un formulario por postulación; se guarda en `evaluaciones_capacitacion`.
- Para descargar el certificado ya subido por el administrador, el funcionario debe completar primero la evaluación. Un administrador puede seguir descargándolo para gestión interna.
- **No se calcula aprobación académica automáticamente a partir de la encuesta**: el resultado aprobado sigue siendo una decisión de la administración (Etapa 8).

## Pruebas pendientes en instalación real
1. `php artisan migrate` con respaldo previo.
2. Crear curso de días corridos y otro de días individuales; validar fecha y cantidades.
3. Crear curso con horarios de postulaciones; comprobar cierre al minuto exacto con `APP_TIMEZONE=America/Santiago`.
4. Importar consolidado municipal, luego repetir el archivo y comparar totales; verificar RUT, fechas, formatos mixtos y adjuntos.
5. Comprobar comportamiento de QR en día individual y fuera de él.
6. Aprobar resultado y subir certificado: antes de la evaluación debe denegar la descarga; después debe permitirla.

## Privacidad
El archivo XLSX contiene datos identificatorios de funcionarios. Se dejó **fuera del ZIP de código**; debe cargarse solo en la instalación municipal, con controles de acceso y un respaldo adecuado.
