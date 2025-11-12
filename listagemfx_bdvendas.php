<?php
require "BasedeDados.php";

$sql = "SELECT Codigo, Nome, Morada, Telefone FROM clientes WHERE Morada = 'Funchal'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Clientes de Funchal</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "Código: " . $row["Codigo"] . 
             " - Nome: " . $row["Nome"] . 
             " - Morada: " . $row["Morada"] . 
             " - Telefone: " . $row["Telefone"] . "<br>";
    }
} else {
    echo "Não existem clientes registados em Funchal.";
}

$conn->close();
?>
