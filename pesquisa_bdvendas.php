<?php
require "BasedeDados.php";
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Pesquisa por Morada</title>
</head>
<body>
    <h2>Pesquisar Clientes por Morada</h2>
    <form method="GET" action="">
        <label>Morada:</label>
        <input type="text" name="morada" required>
        <input type="submit" value="Pesquisar">
    </form>
    <br>

<?php
if (isset($_GET['morada'])) {
    $morada = $_GET['morada'];
    $sql = "SELECT Codigo, Nome, Morada, Telefone FROM clientes WHERE Morada LIKE '%$morada%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>
                <tr><th>Código</th><th>Nome</th><th>Morada</th><th>Telefone</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['Codigo']."</td>
                    <td>".$row['Nome']."</td>
                    <td>".$row['Morada']."</td>
                    <td>".$row['Telefone']."</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "Nenhum cliente encontrado.";
    }
}
$conn->close();
?>
</body>
</html>
