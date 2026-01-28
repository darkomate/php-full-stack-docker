# Docker PHP MySQL Full Stack

Firstly create a project directory and add the 'index.php' file. Add the following.
````bash
<?php
phpinfo();
?>
````

Run the command. -d is for detaching the container while -p is for port mapping localhost:8001 to container's port 80.
````bash
docker run -d -p 8001:80 -v ./:/var/www/html --name php-container php:apache
````

To serve the directory with 'message.php' file, add the directory 'serve' and add the 'message.php' file.
````bash
<html>
    <head><title>Message</title></head>
    <body>
        <?php
            if(isset($_GET['message'])) {
                $message = $_GET['message'];

                print "<h3>" . $message . "</h3>";
            } else {
                print "<p>No Message!</p>";
                print "<p>Create a new Message ahora!</p>";
            }
        ?>
</html>
````

Stop the container
```bash
docker stop container D
````

Run the container again.



# Create MySQL Database

Create database directory so that it is persistent 'db' in the root directory. Map the 'db' directory to the docker run command.

````bash
docker run -d -v ./db:/var/lib/mysql --name mysql-container -e MYSQL_ROOT_PASSWORD=password mysql
````

Find IP address of docker container.
````bash
docker inspect mysql-container | grep IPAddr
````

If above command does not work simply omit the pipe findstr command and look for the 'Networks' section with 'IPAddress'.
````bash
docker inspect mysql-container
````



# Create PHPMyAdmin

Create PHPMyAdmin container for managing the MySQL database intuitively. Make sure to include MySQL Container host IP Address. Login with username 'root' and password 'password'.
``` bash
docker run -d --name phpmyadmin-container -e PMA_HOST=172.17.0.2 -P 8080:80 phpmyadmin
````

# Insert Records
Create 'add.php' file to insert records to the MySQL database. 
````bash
<?php

$server = "172.17.0.2";
$username = "root";
$password = "password";
$db = "superhero";

// Create connection
$conn = new mysqli($server, $username, $password, $db);

// Check connection
if($conn->connect_error) {
    die("Connection failed: " . $conn->connnect_error);
}

// SQL to add record
$sql = "INSERT INTO main(name, powers) VALUES ('Addme', 'Laser Eyes'), ('Zagreb Mays', 'Super speed')";

if($conn->query($sql) == TRUE) {
    print "New records added!";
} else {
    print "Error occured: " . $conn->error;
}

// Close connection
$conn->close();

?>
````

However when loading the browser 'localhost:8001/serve/add.php', an error will occur stating that mysqli is not installed.




# Install MySQLi extension permanently.
Create 'Dockerfile' and add the following commands to permanently install mysqli in the php-apache container.
````
FROM php:apache
RUN docker-php-ext-install mysqli
EXPOSE 80
````

Stop the previous 'php-container'.
````bash 
docker stop php-container
````

Remove the previous 'php-container'.
````bash
docker rm php-container
````

Rebuild the php-container which will include the instruction to install 'mysqli'.
````bash
docker build -t php-mysqli-container .
````

Run the rebuilt newly created php-mysqli-container image.
````bash
docker run -d -v ./:var/www/html -p 8001:80 --name php-mysqli-container php-mysqli-container



# Use docker-compose to create container services.
In the root directory create 'docker-compose.yml' file to add all above containers.
````bash
version: '3.8'

services:
  apache-php:
    image: php-mysqli-container
    build:
      context: .
      dockerfile: Dockerfile
    volumes:
      - ./:/var/www/html
    ports:
      - 8001:80
    networks:
      - app-network
  
  mysql:
    image: mysql
    volumes:
      - ./db:/var/lib/mysql
    environment:
      MYSQL_ROOT_PASSWORD: password
    networks:
      - app-network
  
  phpmyadmin:
    image: phpmyadmin
    environment:
      PMA_HOST: mysql # uses the same mysql host highlighted in mysql service
    ports:
      - 8081:80
    depends_on:
      - mysql
    networks:
      - app-network
  
networks:
  app-network:
    driver: bridge
````

Run the above file.
````bash
docker compose up -d
````