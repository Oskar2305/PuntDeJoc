# Etapa 2 · Punto de Juego con PHP, sin base de datos

Solo la página de actividades es PHP. Inicio y Torneo siguen siendo HTML estático de la etapa 1, con el enlace a Actividades apuntando a `activitats.php`. Todas usan el tema Frutiger Aero.

## Archivos
- public/activitats.php: lista de actividades y plantilla que genera HTML.
- public/index.html, public/torneig.html: páginas estáticas sin cambios (salvo el enlace a activitats.php).
- public/style.css: tema Frutiger Aero de la etapa 1.

## Requisitos
Apache HTTP Server integrado con PHP-FPM y PHP 8.2 o posterior. PHP CLI permite comprobar sintaxis, pero no demuestra la integración con Apache.

## Despliegue del encargo
1. Conserva identificable la entrega estática.
2. Configura Apache para ejecutar PHP mediante PHP-FPM según tu distribución.
3. Publica el contenido de public/ en una ubicación servida por Apache. No publiques este README.
4. Solicita primero activitats.php por HTTP; comprueba después el acceso a la URL del directorio.
5. Verifica actividades, CSS, hora generada y código fuente recibido. El navegador debe recibir HTML, no PHP.

No es suficiente abrir el archivo como file:// ni usar el servidor de desarrollo de PHP para acreditar el encargo. No se necesita MariaDB.

## Leer el código
- `$activitats`: lista de datos (título, tipo, fecha, lugar, plazas, enlace).
- `foreach`: genera un bloque HTML para cada actividad.
- `<?= ... ?>`: imprime el resultado de una expresión.
- `h(...)`: escapa texto al insertarlo en HTML.
- `date(...)`: calcula la hora en el servidor.

Añade al menos una actividad y adapta la identidad visual de Punto de Juego. Los datos siguen en el código: no hay formularios ni almacenamiento gestionado por el usuario.

## Comprobación de sintaxis
Desde esta carpeta, con PHP CLI instalado: `php -l public/activitats.php`. Después verifica el resultado en Apache, porque son comprobaciones diferentes.
