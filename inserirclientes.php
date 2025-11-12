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

$sql = "INSERT INTO clientes (Nome,Morada,Telefone)
VALUES ('Nikita', 'Funchal', '3242342234');";
$sql .= "INSERT INTO clientes (Nome,Morada,Telefone)
VALUES ('Joao', 'Santo António', '234234234');";
$sql .= "INSERT INTO clientes (Nome,Morada,Telefone)
VALUES ('Fransisco', 'Ajuda', '234234234');";
$sql .= "INSERT INTO clientes (Nome,Morada,Telefone)
VALUES ('Kirill', 'Pico do Areeiro', '234234234');";
$sql .= "INSERT INTO clientes (Nome,Morada,Telefone)
VALUES ('Lee', 'Barreiros', '234234234');";
$sql .= "INSERT INTO clientes (Nome,Morada,Telefone)
VALUES ('Camacho', 'Camara de Lobos', '234234243');";

if ($conn->multi_query($sql) === TRUE) {
    echo "Novo registo criado";
} else {
    echo "Erro: ". $sql. "<br>" . $conn->error;
}

$conn->close();
?>