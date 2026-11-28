# Sistema de Capacitaciones – Municipalidad de Puerto Montt
## Revisión y correcciones iniciales (20-11-2026)

### Alcance realizado
- Seguridad: el middleware de perfiles ahora exige rol exacto y cuenta activa; el registro público quedó deshabilitado.
- Eloquent: se alinearon los nombres de las tablas con las migraciones originales en singular (`capacitacion`, `postulacion`, `empresa`, `area`, `calidad_juridica`, `escalafon`). Se corrigieron las referencias en migraciones posteriores.
- Capacitación: registro, validación de fechas, cupos y archivos PDF; edición con ID y actualización; formularios multipart, persistencia en almacenamiento público.
- Postulaciones: verificación de período vigente, duplicados y cupos aprobados; las nuevas solicitudes quedan en estado 0 (pendiente). Se preserva 1 (aprobada) y se reserva 2 (rechazada) para la siguiente etapa.
- Vistas: se muestra estado al funcionario y listas reales de postulaciones pendientes al administrador; se eliminaron datos inventados en la lista de capacitaciones finalizadas.
- Migración nueva: unicidad por funcionario/capacitación.

### Pendiente y advertencias importantes
1. **No se probó con una base de datos real.** No ejecutar migraciones en producción sin respaldo y revisión del esquema existente. Si la BD de producción usa las tablas plurales que tenían los modelos, se requiere una migración adaptada a esa instalación antes de aplicar estos cambios.
2. La nueva clave única fallará si existen registros duplicados previos: revisarlos primero y definir qué registro conservar.
3. Si una base de datos ya tiene postulaciones, verificar qué significa en realidad `confirmacion_postulacion=1` antes de reinterpretarlas como aprobadas: el código original asignaba 1 al registrarlas.
4. **Aprobación/rechazo por administrador no implementados**, a la espera de reglas y requisitos siguientes.
5. Gestión de usuarios, funcionarios y empresas capacitadoras contiene formularios/controladores incompletos y falta adaptarlos al esquema real; el formulario de registro de usuarios usa `name`, campo no existente en tabla `users`.
6. La pantalla de creación de capacitaciones todavía utiliza empresas fijas por ID (1,2,3); debe reemplazarse por catálogo dinámico cuando se complete mantenimiento de empresas.
7. No se probaron correos, servicios externos, PHP-FPM, acceso real al storage o una instalación completa.
8. El proyecto fue subido con un archivo `.env` con configuración sensible; **el paquete entregado excluye `.env`**. Crear el propio `.env` y ajustar credenciales; rotar claves o contraseñas expuestas cuando corresponda.

### Preparación de entorno
1. Contar con PHP compatible, Composer y extensiones necesarias (incluidas mbstring, DOM/XML y driver de base de datos).
2. `composer install` y `cp .env.example .env`; configurar BD y APP_URL.
3. `php artisan key:generate` (solo en una instalación nueva; nunca regenerar en producción sin evaluar consecuencias).
4. Hacer copia de seguridad. Revisar migraciones y datos antes de `php artisan migrate`.
5. `php artisan storage:link` para los adjuntos PDF.

### Verificaciones realizadas
- `php -l` sobre controladores/modelos/migraciones/rutas: sin errores de sintaxis.
- `php artisan route:list`: se cargaron las rutas de administración y funcionarios.
- No se pudo ejecutar PHPUnit ni compilación de vistas por falta de extensiones `dom`, `mbstring`, `xml` y `xmlwriter` en el entorno de revisión.
