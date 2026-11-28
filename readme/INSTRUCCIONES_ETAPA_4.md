# Etapa 4: prevención visual de postulaciones duplicadas

- Se consulta la postulación del usuario autenticado mediante `id_funcionario` y `id_capacitacion`.
- En el inicio, catálogo y detalle se muestra el estado: pendiente (0), aprobada (1), rechazada (2).
- Cuando ya existe postulación, desaparece el botón de inscripción y se ofrece el acceso a «Mis cursos».
- Se mantiene la validación del servidor y la restricción única de la base de datos. La interfaz por sí sola no garantiza unicidad.
- En la ficha de un curso sin postulación se oculta el botón si el plazo está cerrado o ya se ocuparon todos los cupos aprobados.

## Instalar
Reemplazar los archivos modificados y ejecutar `php artisan optimize:clear`.
No se requieren migraciones nuevas ni `migrate:fresh`.

## Pruebas sugeridas
1. Ingresar como funcionario sin postulaciones: se ve «Postular a este curso».
2. Postular y volver a inicio, catálogo y ficha: se muestra «Postulación pendiente» y no el botón.
3. Cambiar manualmente en BD el estado a 1 o 2 y comprobar la etiqueta correspondiente.
4. Intentar enviar POST duplicado por fuera de la interfaz: debe rechazarse (la protección del servidor permanece).
5. Entrar con otro funcionario: su botón no debe verse afectado por la postulación del primero.

Nota: se revisó la sintaxis PHP del controlador, pero se requiere verificar en navegador y con la base de datos conectada.
