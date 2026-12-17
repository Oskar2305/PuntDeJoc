# Informe de recreación del entorno — «Punto de Juego» (Zaid)

La recreación del entorno de Zaid en **Ubuntu** ha salido **redonda**. Aunque la documentación original estaba pensada para **Fedora 42** (con `dnf`, `httpd` y SELinux), la migración a la pila de Ubuntu (`apt`, `apache2`, AppArmor y **PHP 8.5**) se resolvió con total soltura, demostrando la robustez de la arquitectura del proyecto y su facilidad para desplegarse en distintos sistemas Linux.

## Valoración general

* **Portal PHP nativo al 100 %:** Apache, PHP-FPM 8.5 y MariaDB están activos, comunicándose correctamente y con la separación de seguridad intacta (`src/funciones.php` fuera de la raíz documental y `resultats.php` bloqueado).
* **Seguridad y despliegue limpios:** Se corrigió la ubicación del repositorio para que no quedara expuesto bajo `/var/www/html/`, dejando únicamente los archivos públicos en la raíz web y el código interno protegido en `/var/www/src/`.
* **Resolución ágil de incidencias:** Todos los escollos propios de cambiar de distribución (diferencias de paquetes, conflicto de claves de Docker en APT y variables de entorno de Compose) se diagnosticaron y resolvieron rápidamente sobre la marcha.

## Resultados de verificación

| Prueba / Endpoint | Resultado obtenido | Estado |
| :--- | :--- | :--- |
| `http://localhost/` (`index.php`) | `200 OK` | Correcto |
| `http://localhost/activitats.php` | `200 OK` | Correcto |
| `http://localhost/torneig.php` | `200 OK` | Correcto |
| `http://localhost/src/funciones.php` | `404 Not Found` (protegido fuera del docroot) | Correcto |
| `http://localhost/resultats.php` | `403 Forbidden` (escritura desactivada) | Correcto |
| Servicios `apache2`, `mariadb`, `php8.5-fpm` | `active` | Correcto |

## Incidencias superadas durante la réplica

1. **Salto a PHP 8.5 en Ubuntu:** En lugar del PHP 8.3 habitual de Ubuntu 24.04, el equipo contaba con **PHP 8.5**. Se detectó rápidamente, se adaptó la ruta del pool (`/etc/php/8.5/fpm/pool.d/www.conf`) y las variables de conexión quedaron funcionando a la primera.
2. **Reubicación del repositorio:** Al estar clonado inicialmente dentro de `/var/www/html/`, el acceso a `/portal/` arrojaba un error `500` al no encontrar `src/funciones.php`. Tras mover el repo a `/root/punt-de-joc/` y desplegar con `rsync` según el diseño original, todas las rutas pasaron a responder con los códigos HTTP esperados (`200`, `403` y `404`).
3. **Limpieza de repositorios de Docker:** Se identificó un conflicto de firmas `Signed-By` en APT causado por una entrada duplicada (`docker.list` vs. `docker.sources`) y la falta de los valores en `docker/.env`, dejando el camino despejado para levantar los contenedores en los puertos `8081` y `8082`.

## Captura de pantalla:

