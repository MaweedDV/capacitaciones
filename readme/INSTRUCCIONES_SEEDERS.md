# Reinicio de base de datos en desarrollo

Se incorporaron tres seeders: `CatalogosSeeder`, `AdministradorSeeder` y `FuncionariosPruebaSeeder`. El `DatabaseSeeder` ejecuta los dos primeros siempre y el tercero únicamente si se habilita.

## 1. Configurar .env

En tu archivo `.env` local, configura estas variables con valores de tu entorno de desarrollo:

```dotenv
SEED_ADMIN_EMAIL=admin.capacitaciones@tu-dominio-de-pruebas.cl
SEED_ADMIN_RUT=11111111-1
SEED_ADMIN_PASSWORD="Cambia-Esta-Clave-Segura-2026!"
SEED_DEMO_FUNCIONARIOS=true
SEED_FUNCIONARIOS_PASSWORD="Otra-Clave-Segura-2026!"
```

Las direcciones/RUT incluidos son exclusivamente ejemplos ficticios. No incluir contraseñas reales en Git ni publicar el archivo `.env`. Reemplazar el RUT ficticio del administrador si corresponde.

## 2. Crear las tablas y cargar datos

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

**Advertencia:** `migrate:fresh` elimina todas las tablas de la conexión de base de datos configurada. Usarlo solo en desarrollo.

## 3. Resultado esperado

- Un administrador activo (perfil `admin`) con correo y clave definidos en `.env`.
- Catálogos mínimos de áreas, escalafones y calidad jurídica.
- Si `SEED_DEMO_FUNCIONARIOS=true`, tres funcionarios de prueba activos (perfil `funcionario`) con correos `funcionario1@example.test`, `funcionario2@example.test` y `funcionario3@example.test`. Se autentican con `SEED_FUNCIONARIOS_PASSWORD`.
- Sin capacitaciones, empresas ni postulaciones ficticias.

Para generar solo al administrador, dejar `SEED_DEMO_FUNCIONARIOS=false`. Para ejecutar un seeder en particular (con las tablas existentes), usar `php artisan db:seed --class=AdministradorSeeder` o `--class=FuncionariosPruebaSeeder`.

El seeder utiliza `Hash::make()` para las claves. Los RUT de muestra no representan funcionarios reales.
