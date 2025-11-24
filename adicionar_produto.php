<?php
include "conexao.php";

if ($_POST) {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    $sql = "INSERT INTO produtos (nome, categoria, preco, quantidade)
            VALUES ('$nome', '$categoria', '$preco', '$quantidade')";
    
    $conexao->query($sql);

    header("Location: produtos.php");
}
?>
<html>
<body>
<h1>Adicionar Produto</h1>

<form method="POST">
    Nome: <input type="text" name="nome"><br><br>
    Categoria: <input type="text" name="categoria"><br><br>
    Preço: <input type="number" step="0.01" name="preco"><br><br>
    Quantidade: <input type="number" name="quantidade"><br><br>
    <button type="submit">Salvar</button>
</form>

</body>
</html>
