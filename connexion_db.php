<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "elbaraa";

$conn = new mysqli($servername, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}
?>
