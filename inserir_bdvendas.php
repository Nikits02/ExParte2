<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bdvendas";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhada: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['Nome'];
    $morada = $_POST['Morada'];
    $telefone = $_POST['Telefone'];

    $sql = "INSERT INTO clientes (Nome, Morada, Telefone)
            VALUES ('$nome', '$morada', '$telefone')";

    if ($conn->query($sql) === TRUE) {
        echo "Cliente inserido com sucesso! <br><a href='inserir_bdvendas.html'>Voltar</a>";
    } else {
        echo "Erro: " . $conn->error;
    }
} else {
    echo "Por favor, aceda a este ficheiro através do formulário <a href='inserir_bdvendas.html'>Inserir Cliente</a>.";
}

$conn->close();
?>
