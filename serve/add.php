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