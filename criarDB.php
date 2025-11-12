<?php
$servername = "localhost";
$username = "root";
$password = "";

//Criação da conexão
$conn = new mysqli($servername, $username, $password);

//Testar a conexão

if ($conn->connect_error){
    die("Conexão falhada: " . $conn->connect_error);
}


//Criar base de dados
$sql = "CREATE DATABASE bdvendas";
if ($conn->query($sql) === TRUE){
    echo"Base de dados criada com sucesso";
}else{
    echo"Erro na criação da base de dados" . $conn->error;
}
$conn->close();
?>