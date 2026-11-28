# Etapa 6 — Dashboard administrativo y reportes

## Alcance
- Panel de administración con totales reales de capacitaciones, funcionarios, postulaciones pendientes/aprobadas/rechazadas y cupos asignados.
- Últimas 8 postulaciones y cupos de las últimas 8 capacitaciones.
- Página `/admin/reportes` con filtros por capacitación, estado, fechas de creación de postulación y nombre/apellido/RUT.
- Exportación CSV delimitada por punto y coma, UTF-8 con BOM, compatible con Excel; se aplican los filtros activos. Acceso restringido al rol administrador.
- No se realizaron cambios a la base de datos ni a los estados existentes.

## Instalación
1. Respaldar el código y la base de datos del entorno de desarrollo.
2. Copiar los archivos de esta versión sobre el proyecto conservando el `.env` existente, directorios `storage` y las cargas realizadas.
3. Ejecutar `composer install` y `npm install` si no se han instalado dependencias.
4. Ejecutar `php artisan optimize:clear`.
5. Acceder con perfil administrador a `/admin/dashboard` y `/admin/reportes`.

No requiere `php artisan migrate` ni `migrate:fresh`.

## Pruebas manuales recomendadas
1. Registrar una capacitación con cupos y crear postulaciones desde dos funcionarios.
2. Comprobar conteo de pendientes en el panel.
3. Aprobar una y rechazar otra, comprobar las cifras y cupos asignados.
4. Filtrar por estado, capacitación, funcionario y fechas (la fecha corresponde al registro de la postulación).
5. Exportar CSV y comprobar que coincida con los filtros, incluidos caracteres acentuados.
6. Verificar que el perfil funcionario no pueda abrir `/admin/reportes` ni exportarlo.
7. Confirmar que con base de datos vacía el panel no presenta errores.

## Observaciones
- Los cupos asignados son el total de postulaciones aprobadas; los pendientes no ocupan cupos.
- Los totales de cupos consideran todas las capacitaciones, sin excluir finalizadas.
- La exportación es CSV, no XLSX nativo.
- El ZIP no incluye `vendor`, `node_modules`, `.env` ni credenciales.
- Se ejecutó revisión sintáctica de los controladores y rutas. No se pudo ejecutar Laravel ni conectar MySQL en este entorno.
