# Gabinete Jurídico

Aplicación PHP 7.4 o superior con PDO MySQL, organizada con arquitectura MVC ligera.

## Estructura

- `app/Controllers`: valida solicitudes y coordina acciones.
- `app/Models`: consultas y persistencia.
- `app/Views`: presentación HTML.
- `app/Core`: servicios compartidos, incluida la conexión PDO.
- `config/`: configuración local del proyecto.
- `database/`: esquema, migraciones e inicialización del primer administrador.
- `public/`: entrada web, recursos compartidos y ejemplo PDF.

## Instalación local

1. Copia la carpeta completa del proyecto bajo la carpeta web de Laragon/XAMPP.
2. Crea/importa `database/schema.sql` en MySQL para una instalación nueva.
   **Este esquema elimina y vuelve a crear las tablas. No lo ejecutes sobre una
   base con datos que quieras conservar.** Para una base existente, ejecuta
   `database/migrations/001_asunto_procurador.sql`, que agrega la relación sin
   borrar datos.
3. Configura `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASSWORD` si tus credenciales
   difieren de `localhost`, `db_abogados`, `root` y contraseña vacía.
4. Para una base nueva, crea la primera cuenta administradora desde una terminal
   con `php database/create_admin.php`. El registro público solo crea cuentas
   Procurador; el Administrador crea otras cuentas desde su panel.
5. Abre `http://localhost/Abogados_Pweb/public/index.php?route=login`. Si usas
   otro nombre o puerto para la carpeta, ajusta la dirección.
6. Para que los enlaces de recuperación funcionen en tu entorno, define
   `APP_BASE_URL` con la URL pública de la carpeta `public`.

Si puedes configurar Apache, la opción preferida es establecer `public/` como
DocumentRoot del proyecto. El `.htaccess` de la raíz bloquea el acceso web a
`app/`, `config/` y `database/` cuando se usa el proyecto como subcarpeta.

## Rutas principales

- Inicio de sesión: `public/index.php?route=login`
- Panel Admin: `public/index.php?route=dashboard_admin`
- Panel Procurador: `public/index.php?route=dashboard_procurador`
- Clientes: `public/index.php?route=clients`
- Expedientes: `public/index.php?route=matters`
- Usuarios (Admin): `public/index.php?route=users`
- Recuperación: `public/index.php?route=forgot`

## Perfiles y permisos

| Perfil | Acceso |
|---|---|
| Administrador | Panel general, alta/consulta/edición de clientes y expedientes, y administración de cuentas. |
| Procurador | Panel operativo, alta/consulta/edición de clientes y expedientes. No administra cuentas. |

La entrada MVC aplica estas restricciones antes de abrir la conexión a la base de
datos, además de mantener comprobaciones dentro de los controladores.
Solo Admin puede cambiar procuradores asignados. Si un Procurador registra un expediente, queda asignado automáticamente a su cuenta; al editarlo se mantienen las asignaciones actuales.
Los formularios permiten crear y editar; no ofrecen eliminación. Los
procuradores asignados se gestionan desde el formulario de cada expediente.

El ejemplo PDF se encuentra en `public/pdf_gen/` y usa las mismas copias locales
de Bootstrap alojadas en `public/libs/`. Su SQL de demostración está en
`database/examples/pdf_gen_clientes.sql`.