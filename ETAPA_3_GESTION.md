# Etapa 3: gestión de funcionarios y empresas capacitadoras

- El administrador registra y edita funcionarios, con cuenta de acceso y perfil funcionario.
- Al editar, una contraseña vacía conserva la actual.
- Se pueden activar y desactivar funcionarios sin eliminar postulaciones históricas.
- Se registran, editan y activan/desactivan empresas sin eliminarlas.
- Se validan correos/RUT únicos, claves confirmadas y referencias a catálogos.
- Las rutas antiguas de Usuarios redirigen a Funcionarios, pues el formulario anterior estaba incompleto y no incluía columnas requeridas.
- El controlador de capacitaciones entrega las empresas activas a las vistas para el selector dinámico.

## Instalación

Copiar el proyecto sobre la versión de desarrollo (respaldar .env y base de datos). No se requieren migraciones nuevas para esta etapa. `php artisan optimize:clear`.

## Pruebas manuales necesarias

1. Acceder como administrador y registrar un funcionario con catálogos de los seeders.
2. Rechazar correo y RUT duplicados y contraseña sin confirmación.
3. Editar funcionario sin contraseña y confirmar que puede seguir accediendo.
4. Desactivar funcionario y verificar denegación de rutas protegidas.
5. Crear una empresa y comprobar que aparece en la pantalla de capacitaciones (revisar el selector en la vista).
6. Cambiar estado de empresa y verificar que se excluye de las opciones de nuevas capacitaciones.

## Pendiente

Se actualizaron los selectores de empresas en crear y editar capacitaciones. Completar aprobación/rechazo de postulaciones en una etapa posterior. No se probaron operaciones reales contra una base de datos en este entorno.
