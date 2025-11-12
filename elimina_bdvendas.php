<?php
require "BasedeDados.php";

if (isset($_GET['Codigo'])) {
    $id = $_GET['Codigo'];
    $sql = "DELETE FROM clientes WHERE Codigo=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Cliente eliminado com sucesso! <br><a href='listagem_bdvendas.php'>Voltar</a>";
    } else {
        echo "Erro ao eliminar: " . $conn->error;
    }
} else {
    echo "Código de cliente não especificado.";
}

$conn->close();
?>
