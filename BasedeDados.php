<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bdvendas";
//Criação da conexão
$conn = new mysqli($servername, $username, $password, $dbname);
//Testar a conexão
if ($conn->connect_error){
    die("Conexão falhada: " . $conn->connect_error);
}
?>