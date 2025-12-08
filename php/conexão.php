<?php
$servername = "localhost";
$database = "locação";
$username = "root";
$password = "root";

// Criação da conexão
$conn = new mysqli($servername, $username, $password, $database);

// Checagem da conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>