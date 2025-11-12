<?php
require "BasedeDados.php";

$sql = "SELECT * FROM clientes";
$result = $conn->query($sql);

if (!$result) {
    die("Erro na consulta SQL: " . $conn->error);
}

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>Código</th>
            <th>Nome</th>
            <th>Morada</th>
            <th>Telefone</th>
            <th>Editar</th>
            <th>Eliminar</th>
          </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['Codigo']."</td>
                <td>".$row['Nome']."</td>
                <td>".$row['Morada']."</td>
                <td>".$row['Telefone']."</td>
                <td><a href='altera_bdvendas.php?Codigo=".$row['Codigo']."'>Editar</a></td>
                <td><a href='elimina_bdvendas.php?Codigo=".$row['Codigo']."'>Eliminar</a></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum registo encontrado.";
}

$conn->close();
?>
