# **AEA2. Arquitectures Web**

## **0614 \- Desplegament d'aplicacions**

# 

**Estudiant:** Òscar Rojas Pastor  
**Professora:** Alicia Vázquez  
**Mòdul**: [0614 \- Desplegament d'aplicacions](https://aulavirtual.iesthosicodina.cat/course/view.php?id=268)  
**Data de lliurament:** 6 de desembre de 2026

# **1\. Pàgina Estàtica (Apache)**

## **Procediment**

1. **Obtenció dels fitxers.** Descarrega el ZIP.  
2. **Instal·lació del servidor web.** Obre el terminal i instal·la Apache amb:

```
sudo apt install apache2
```

3. **Inici del servei.** Inicia el servei d'Apache i verifica que s'està executant correctament:

```
sudo systemctl start apache2
sudo systemctl status apache2
```

4. **Desplegament del contingut:** Mou el ZIP descarregat al directori arrel del servidor “/var/www/html” i descomprimeix-lo.  
5. **Verificació:** Obre el navegador web i cerca “http\://localhost” per visualitzar el web.

# **2\. Portal Dinàmic amb PHP (Apache \+ PHP-FPM)**

## **Procediment**

1. **Obtenció dels fitxers:** Descarrega el ZIP.  
2. **Instal·lació de PHP:** Instal·la la versió 8.5 de PHP i el FPM i habilita la seva configuració a Apache:

```
sudo apt install php8.5 php8.5-fpm php8.5-cli
sudo a2query -c php8.5-fpm
sudo a2enconf php8.5-fpm
```

3. **Comprovació del servei PHP:** Assegura't que el servei PHP-FPM està actiu:

```
sudo systemctl status php8.5-fpm
```

4. **Habilitació de mòduls d'Apache:** Activa els mòduls necessaris per PHP:

```
sudo a2enmod proxy_fcgi setenvif
```

5. **Reinici del servei:** Recarrega la configuració d'Apache:

```
sudo systemctl reload apache2
```

6. **Desplegament del contingut:** Mou el ZIP descarregat al directori arrel del servidor “/var/www/html” i descomprimeix-lo.  
7. **Verificació:** Obre el navegador web i cerca “http\://localhost” per visualitzar el web.

# **3\. Dades i classificació (MariaDB)**

## **Procediment**

1. **Obtenció dels fitxers:** Descarrega el ZIP i el fitxer Markdown amb les comandes de la base de dades.  
2. **Instal·lació del MariaDB:** Instal·la el servidor MariaDB:

```
sudo apt install mariadb-server
```

3. **Creació d'usuari:** Utilitza la comanda “mariadb” i després crea l'usuari desitjat per a PHP:

```sql
CREATE USER 'usuariPHP'@'localhost' IDENTIFIED BY 'contrasenya';
```

4. **Assignació de permisos:** Dona  permisos totals sobre la base de dades i refresca els permisos:

```sql
GRANT ALL PRIVILEGES ON puntdejoc.* TO 'usuariPHP'@'localhost';
FLUSH PRIVILEGES;
```

5. **Creació de la base de dades:** Executa dins de la consola de MariaDB les les comandes del  fitxer Markdown per crear  la base de dades, les taules i els registres inicials.  
6. **Desplegament del contingut:** Mou el ZIP descarregat al directori arrel del servidor “/var/www/html” i descomprimeix-lo.  
7. **Configuració de la connexió:** Edita el fitxer “public/index.php” i afegeix el següent bloc de codi  just abans del “try catch” utilitzant el teu usuari i contrasenya:

```sql
require __DIR__ . '/../src/funciones.php';

$host = 'localhost';
$db = 'puntdejoc';
$user = 'usuariPHP';
$pass = 'contrasenya';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
```

8. **Verificació:**  Obre el navegador web i cerca “http\://localhost” per visualitzar la web amb les dades de MariaDB.

# 

# **4\. Aplicació Java (Tomcat 10\)**

## **Procediment**

1. **Obtenció dels fitxers:** Descarrega el ZIP.  
2. **Instal·lació de Java i Tomcat:** Instal·la OpenJDK 21 i el servidor Tomcat 10:

```
sudo apt install openjdk-21-jdk tomcat10 -y
```

3. **Creació d'usuari:** Entra a “mariadb” i crea un usuari per a Tomcat:

```sql
CREATE USER 'usuariTomcat'@'localhost' IDENTIFIED BY 'contrasenya';
```

4. **Assignació de permisos:** Dona  permisos totals sobre la base de dades i refresca els permisos:

```sql
GRANT ALL PRIVILEGES ON puntdejoc.* TO 'usuariTomcat'@'localhost';
FLUSH PRIVILEGES;
```

5. **Configuració de la connexió:** Crea el fitxer “/etc/tomcat10/Catalina/localhost/tornejos.xml” amb la informació del usuari creat:

```xml
<Context>
    <Environment name="jdbcUrl" value="jdbc:mariadb://localhost:3306/puntdejoc" type="java.lang.String" override="false"/>
    <Environment name="jdbcUser" value="usuariTomcat" type="java.lang.String" override="false"/>
    <Environment name="jdbcPassword" value="contrasenya" type="java.lang.String" override="false"/>
</Context>
```

6. **Configuració de la connexió (HTTP):** Assegura't que l'arxiu “/etc/tomcat10/server.xml”  inclou la següent adreça:

```xml
<Connector port="8080" address="127.0.0.1" protocol="HTTP/1.1" connectionTimeout="20000" redirectPort="8443" />
```

7. **Assignació de permisos (Arxiu):** Dona permisos a tomcat al fitxer de context creat:

```
sudo chown root:tomcat /etc/tomcat10/Catalina/localhost/tornejos.xml
```

   

8. **Desplegament del contingut:** Extreu el ZIP, copia “tornejos.war” a “/var/lib/tomcat10/webapps” i canvia'n el propietari:

```
sudo cp tornejos.war /var/lib/tomcat10/webapps/
sudo chown tomcat:tomcat /var/lib/tomcat10/webapps/tornejos.war
```

9. **Reinici del servei:** Reinicia Tomcat i verifica que no hi hagi errors:

```
sudo systemctl restart tomcat10
sudo systemctl status tomcat10
```

10.  **Verificació:** Obre el navegador web i cerca “[http\://127.0.0.1:8080/tornejos/](http://127.0.0.1:8080/tornejos/)” per visualitzar la web.

# **5\. Desplegament en contenidors (Docker i Compose)**

## **5.1.  Primer contenidor: la web estàtica (Procediment)**

1. **Obtenció dels fitxers:** Descarrega el ZIP i l'script “intalacioDockerCompose.sh”.  
2. **Instal·lació de Docker i Portainer:** Executa l'script d'instal·lació, al navegador web cerca “[https\://localhost:9443](https://localhost:9443)” :

```
sudo bash intalacionDockerCompose.sh
```

3. **Configuració de Portainer:** Crea l'usuari administrador. Si et demana el token de seguretat, utilitza la següent comanda per obtenir-ho:

```
sudo docker logs portainer
```

4. **Comprobació del contenidor:** Extreu el ZIP, entra dins la carpeta amb el terminal i crea un contenidor Apache:

```
sudo docker run -d --name aea2-apache -p 127.0.0.1:8081:80 --mount type=bind,source="$(pwd)/estatica",target=/usr/local/apache2/htdocs,readonly httpd:2.4
sudo docker ps
sudo docker logs aea2-apache
```

5. **Verificació:** Verifica la web a “http\://127.0.0.1:8081/”. Un cop comprovada, atura i elimina el contenidor:

```
sudo docker stop aea2-apache
sudo docker rm aea2-apache
```

## 

## **5.2. Desplegar els serveis (Procediment)**

6. **Creació de claus:** Duplica l’arxiu “.env.example” i genera tres claus hexadecimals aleatòries i introdueix-les al fitxer “.env”:

```
cp .env.example .env
openssl rand -hex 16 # Clau 1
openssl rand -hex 16 # Clau 2
openssl rand -hex 16 # Clau 3
nano .env
// Dins del ".env"
DB_ROOT_PASSWORD=primera_clave_generada
PHP_DB_PASSWORD=segunda_clave_generada
JAVA_DB_PASSWORD=tercera_clave_generada
```

7. **Validació de claus:** Comprova que l'arxiu de “.env” no té errors (si no retorna cap missatge, està bé):

```
sudo docker compose config --quiet
```

8. **Creació de contenidors:** Des del directori on es troba “compose.yaml”,  crea els contenidors i verifica que el seu estat sigui “Healthy”:

```
sudo docker compose up --build -d db
sudo docker compose up --build -d web
sudo docker compose up --build -d java
sudo docker compose ps
```

9. **Verificació:** Comprova des del navegador que els contenidors funcionen correctament:  
   * **Web i PHP:** “http\://127.0.0.1:8081/”  
   * **Java i Tomcat:** “http\://127.0.0.1:8082/tornejos”

# **Taula d’Incidències**

| Encarrec | Servei | Funciona | Problema | Solució |
| :---: | :---: | :---: | :---: | :---: |
| **1** | Apache | Si | Cap | \- |
| **2** | PHP-FPM | Si | Cap | \- |
| **3** | MariaDB | Si | Salta el try catch en comptes de mostrar informació | [Donar permisos](#bookmark=id.2b1jrlr4anwm) a l’usuari creat per a PHP |
| **4** | Java/Tomcat | Si | Cap | \- |
| **5** | Docker | Si | Error en la creació del contenidor web | [Esborrar el contenidor](#bookmark=id.2aaqv3vcqirq) apache creat per la primera part de l’exercici |

