<?php
require "BasedeDados.php";

if (isset($_GET['Codigo'])) {
    $id = $_GET['Codigo'];
    $sql = "SELECT * FROM clientes WHERE Codigo=$id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['Codigo'];
    $nome = $_POST['Nome'];
    $morada = $_POST['Morada'];
    $telefone = $_POST['Telefone'];

    $sql = "UPDATE clientes SET Nome='$nome', Morada='$morada', Telefone='$telefone' WHERE Codigo=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Cliente atualizado com sucesso! <br><a href='listagem_bdvendas.php'>Voltar</a>";
    } else {
        echo "Erro: " . $conn->error;
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Alterar Cliente</title>
</head>
<body>
    <h2>Alterar Cliente</h2>
    <form method="POST" action="">
        <input type="hidden" name="Codigo" value="<?php echo $row['Codigo']; ?>">
        Nome: <input type="text" name="Nome" value="<?php echo $row['Nome']; ?>"><br><br>
        Morada: <input type="text" name="Morada" value="<?php echo $row['Morada']; ?>"><br><br>
        Telefone: <input type="text" name="Telefone" value="<?php echo $row['Telefone']; ?>"><br><br>
        <input type="submit" value="Guardar Alterações">
    </form>
</body>
</html>
