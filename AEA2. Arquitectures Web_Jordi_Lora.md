# **AEA2. Arquitectures Web**

## **0614 \- Desplegament d'aplicacions**

# 

**Estudiant:** Jordi Lora Cuevas  
**Professora:** Alicia Vázquez  
**Mòdul**: [0614 \- Desplegament d'aplicacions](https://aulavirtual.iesthosicodina.cat/course/view.php?id=268)  
**Data de lliurament:** 6 de desembre de 2026

**Índex**

**[Encarrec 1\. Pàgina Estàtica	1](#encarrec-1.-pàgina-estàtica)**

[**Encarrec 2\. Portal Dinàmic amb PHP	2**](#encarrec-2.-portal-dinàmic-amb-php)

[**Encarrec 3\. Dades i classificació	3**](#encarrec-3.-dades-i-classificació)

[**Encarrec 4\. Aplicació Java	5**](#encarrec-4.-aplicació-java)

[**Encarrec 5\. Desplegament en contenidors	7**](#encarrec-5.-desplegament-en-contenidors)

[**Taula d’Incidències	9**](#taula-d’incidències)

# **Encarrec 1\. Pàgina Estàtica** {#encarrec-1.-pàgina-estàtica}

**Primer pas**: Descarregar el ZIP.  
**Segon pas**: Instal·lar apache a la terminal amb la següent comanda:

```
sudo apt install apache2
```

**Tercer pas**: Iniciar el servei amb la següent comanda i comprovar que está actiu:

```
sudo systemctl start apache2
```

```
sudo systemctl status apache2
```

**Quart pas**: Moure el ZIP descarregat a la carpeta “/var/www/html” i extreure-ho.  
**Cinquè pas**: En el buscador, cerca “localhost” i et mostrarà la pàgina web estàtica.

# 

# **Encarrec 2\. Portal Dinàmic amb PHP** {#encarrec-2.-portal-dinàmic-amb-php}

**Primer pas**: Descarregar el ZIP.  
**Segon pas**: Instal·lar PHP-FPM amb la següent comanda i activar la configuració:

```
sudo apt install php8.5 php8.5-fpm php8.5-cli
sudo a2query -c php8.5-fpm
sudo a2enconf php8.5-fpm
```

**Tercer pas**: Comprova que està activat amb la següent comanda:

```
sudo systemctl status php8.5-fpm
```

**Quart pas**: Activar el proxy de Apache amb la següent comanda:

```
sudo a2enmod proxy_fcgi setenvif
```

**Cinquè pas**: Fer un reload del servei Apache amb la següent comanda:

```
sudo systemctl reload apache2
```

**Sisè pas**: Moure el ZIP descarregat a la carpeta “/var/www/html” i extreure-ho.  
**Setè pas**: En el buscador, cerca “localhost” i et mostrarà la pàgina web dinàmica.

# **Encarrec 3\. Dades i classificació** {#encarrec-3.-dades-i-classificació}

**Primer pas**: Descarregar el ZIP.  
**Segon pas**: Instal·lar MariaDB amb la següent comanda:

```
sudo apt install mariadb-server
```

**Tercer pas**: Entrar amb la comanda “mariadb” i crear un usuari per a PHP:

```sql
CREATE USER 'usuariPHP'@'localhost' IDENTIFIED BY 'contrasenya';
```

**Quart pas**:  Dona permisos a l’usuari creat amb la següent comanda:

```sql
GRANT ALL PRIVILEGES ON puntdejoc.* TO 'usuariPHP'@'localhost';
FLUSH PRIVILEGES;
```

**Cinquè pas**: Descarregar el markdown amb informació per a crear la base de dades, les taules i les dades de cada taula. Executa les comandes dins mariadb.  
**Sisè pas**: Moure el ZIP descarregat a la carpeta “/var/www/html” i extreure-ho.

**Setè pas**: Afegir aquestes línies de codi a l’arxiu “public/index.php” amb l’usuari creat prèviament.  Introdueix aquest codi abans del try catch.

```php
require __DIR__ . '/../src/funciones.php';

$host = 'localhost';
$db = 'puntdejoc';
$user = 'usuariPHP'; //El teu usuari 
$pass = 'contrasenya'; // La teva contrasenya
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
```

**Vuitè pas**: En el buscador, cerca “localhost” i et mostrarà la pàgina web amb la informació de la base de dades.

# **Encarrec 4\. Aplicació Java** {#encarrec-4.-aplicació-java}

**Primer pas**: Descarregar el ZIP.  
**Segon pas**: Instal·lar JDK 21 i Tomcat  10 amb la següent comanda:

```
sudo apt install openjdk-21-jdk tomcat10 -y
```

**Tercer pas**: Entrar amb la comanda “mariadb” i crear un usuari per a Tomcat:

```sql
CREATE USER 'usuariTomcat'@'localhost' IDENTIFIED BY 'contrasenya';
```

**Quart pas**:  Dona permisos a l’usuari creat amb la següent comanda:

```sql
GRANT ALL PRIVILEGES ON puntdejoc.* TO 'usuariTomcat'@'localhost';
FLUSH PRIVILEGES;
```

**Cinquè pas**: Crear l’arxiu de configuració en “/etc/tomcat10/Catalina/localhost/tornejos.xml*”* amb la següent informació:

```xml
<Context>
    <Environment name="jdbcUrl" value="jdbc:mariadb://localhost:3306/puntdejoc" type="java.lang.String" override="false"/>
    <Environment name="jdbcUser" value="usuariTomcat" type="java.lang.String" override="false"/>
    <Environment name="jdbcPassword" value="contrasenya" type="java.lang.String" override="false"/>
</Context>

```

**Sisè pas**: Afegir aquesta informació a l’arxiu “/etc/tomcat10/server.xml”, el codi quedarà així:

```xml
<Connector port="8080" address="127.0.0.1" protocol="HTTP/1.1" connectionTimeout="20000" redirectPort="8443" />

```

**Setè pas**: Donar permisos a tomcat per poder llegir l’arxiu de tornejos.xml:

```
sudo chown root:tomcat /etc/tomcat10/Catalina/localhost/tornejos.xml
```

**Vuitè pas**: Extreure l’arxiu ZIP i copiar l’arxiu “tornejos.war” a la carpeta “/var/lib/tomcat10/webapps/” i donar permisos a tomcat sobre l’arxiu:

```
sudo cp tornejos.war /var/lib/tomcat10/webapps/ 
sudo chown tomcat:tomcat /var/lib/tomcat10/webapps/tornejos.war
```

**Novè pas**: Reiniciar el servei  de tomcat:

```
sudo systemctl restart tomcat10
sudo systemctl status tomcat10
```

**Deuè pas**: En el buscador, cerca “http\://127.0.0.1:8080/tornejos/” i et mostrarà la pàgina web.

# **Encarrec 5\. Desplegament en contenidors** {#encarrec-5.-desplegament-en-contenidors}

**Primer pas**: Descarregar el ZIP i l’arxiu “intalacioDockerCompose.sh”.  
**Segon pas**: Executa l’arxiu bash i entra a la web del Portainer “https\://localhost:9443”.

```
sudo bash intalacioDockerCompose.sh
```

**Tercer pas**: Crea un compte d’admin al Portainer, el token que et demana es pot trobar amb la següent comanda:

```
sudo docker logs portainer
```

**Quart pas**: Extreu el ZIP, entra a la carpeta desde terminal i fes les següents comandes. Comprova la creació en la pàgina web del Portrainer.

```
sudo docker run -d --name aea2-apache -p 127.0.0.1:8081:80 --mount type=bind,source="$(pwd)/estatica",target=/usr/local/apache2/htdocs,readonly httpd:2.4
sudo docker ps
sudo docker logs aea2-apache
```

**Cinquè** **pas**: En el buscador, cerca “[http\://127.0.0.1:8081/](http://127.0.0.1:8081/)” i comprova que mostra la pàgina web. Una vegada comprovat, para i esborra-ho del docker amb les següents comandes:

```
sudo docker stop aea2-apache
sudo docker rm aea2-apache
```

**Sisè pas**: Copia l’arxiu “.env.example” amb el nom “.env”. Després, crea tres claus diferentes i edita “.env” per afegir les claus.

```
cp .env.example .env
openssl rand -hex 16 // Crea la clau 1
openssl rand -hex 16 // Crea la clau 2
openssl rand -hex 16 // Crea la clau 3
nano .env
// Dins del ".env"
DB_ROOT_PASSWORD=primera_clave_generada PHP_DB_PASSWORD=segunda_clave_generada 
JAVA_DB_PASSWORD=tercera_clave_generada
```

**Setè pas**: Valida la configuració amb la següent comanda, si no mostra cap error, la configuració és vàlida.

```
sudo docker compose config --quiet
```

**Vuitè pas**: Desde la carpeta del projecte, on està “compose.yaml”, executa les següents comandes:

```
sudo docker compose up --build -d db
sudo docker compose up --build -d web
sudo docker compose up --build -d java
// Tots haurien de mostrar "Healthy" en la següent comanda.
sudo docker compose ps
```

**Novè pas**: Comprova que es mostren les pàgines web a “[http\://127.0.0.1:8081/](http://127.0.0.1:8081/)” (Web i PHP) i també a “[http\://127.0.0.1:8082/tornejos/](http://127.0.0.1:8082/tornejos/)” (Java/Tomcat)

# **Taula d’Incidències** {#taula-d’incidències}

| Encarrec | Servei | Funciona | Problema | Solució |
| :---: | :---: | :---: | :---: | :---: |
| **1** | Apache | Si | Cap | \- |
| **2** | PHP-FPM | Si | Cap | \- |
| **3** | MariaDB | Si | Salta el try catch en comptes de mostrar informació | [Donar permisos](#bookmark=id.namu7b3w6s6h) a l’usuari creat per a PHP |
| **4** | Java/Tomcat | Si | Cap | \- |
| **5** | Docker | Si | Error en la creació del contenidor web | [Esborrar el contenidor](#bookmark=id.lo0yigoyer69) apache creat per la primera part de l’exercici |

