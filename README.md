#  Spotify History - Sistema de Historial Musical

¡Bienvenido al proyecto **Spotify History**! Esta es una aplicación web local desarrollada en PHP y MySQL que permite visualizar un registro de los artistas más escuchados y sus respectivos álbumes mediante una arquitectura relacional.

##  Características
- **Base de Datos Relacional:** Conexión mediante llaves foráneas (`FOREIGN KEY`) con restricciones en cascada (`ON DELETE CASCADE`).
- **Consultas Avanzadas:** Uso de `INNER JOIN` para unificar la información de álbumes y artistas en tiempo real.
- **Interfaz Limpia:** Visualización estructurada en una tabla dinámica con HTML y control de renderizado de imágenes.

##  Estructura de la Base de Datos

El sistema utiliza una base de datos llamada `spotify-history` compuesta por las siguientes dos tablas relacionadas:

### 1. Tabla `artistas`
Guarda la información general de los solistas o bandas musicales.
- `artistaId` (INT, PK, Auto-increment): Identificador único del artista.
- `nombre` (VARCHAR): Nombre de la banda o solista.
- `inicio_carrera` (INT): Año en que comenzó el artista.
- `origen` (VARCHAR): País de procedencia.
- `genero` (VARCHAR): Estilo musical principal.
- `tipo` (VARCHAR): Define si es "Banda" o "Solista".
- `oyentes_mensuales` (INT): Cantidad de oyentes estimados en la plataforma.

### 2. Tabla `albumes`
Guarda los registros de los discos musicales y se conecta con la tabla de artistas.
- `albumId` (INT, PK, Auto-increment): Identificador único del álbum.
- `titulo` (VARCHAR): Nombre del álbum.
- `artistaId` (INT, FK): Enlace con la tabla `artistas` (Llave Foránea).
- `lanzamiento` (INT): Año de publicación del disco.
- `total_canciones` (INT): Número de pistas que incluye el álbum.
- `discografica` (VARCHAR): Sello discográfico encargado de la distribución.

### Ejemplos de Registros

Para ilustrar el contenido de la base de datos, aquí hay una pequeña muestra de cómo se ven los registros almacenados:

**Tabla `artistas` (Muestra):**

| artistaId | nombre | inicio_carrera | origen | genero | tipo | oyentes_mensuales |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Billie Eilish | 2015 | Estados Unidos | Pop Alternative | Solista | 75000000 |
| 2 | Mitski | 2012 | Estados Unidos | Indie Rock / Art Pop | Solista | 30000000 |
| 3 | The Warning | 2013 | México | Hard Rock | Banda | 2000000 |

**Tabla `albumes` (Muestra):**

| albumId | titulo | artistaId | lanzamiento | total_canciones | discografica |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Hit Me Hard and Soft | 1 | 2024 | 10 | Darkroom / Interscope |
| 2 | The Land Is Inhospitable... | 2 | 2023 | 11 | Dead Oceans |
| 3 | Error | 3 | 2022 | 14 | Lava Records |


##  Tecnologías Utilizadas
- **Backend:** PHP 8
- **Base de Datos:** MySQL / MariaDB (vía phpMyAdmin)
- **Frontend:** HTML5 básico
- **Servidor Local:** XAMPP


##  Instrucciones de Instalación (Para el Evaluador)

Para ejecutar este proyecto en su entorno local, por favor siga estos pasos:

1. **Clonar o descargar el repositorio** dentro de su carpeta de servidor local (ej. `C:\xampp\htdocs\spotify-history\`).
2. **Importar la Base de Datos:**
   - Abra **phpMyAdmin**.
   - Cree una nueva base de datos llamada `spotify-history`.
   - Vaya a la pestaña **Importar** y seleccione el archivo `spotify-history.sql` que viene incluido en la raíz de este repositorio.
3. **Configurar la Conexión:**
   - Si su servidor local tiene credenciales distintas (usuario o contraseña), recuerde editarlas en el archivo `conn.php`.
4. **Ejecutar:**
   - Inicie los módulos de Apache y MySQL en XAMPP.
   - Abra su navegador e ingrese a: `http://localhost/spotify-history/`