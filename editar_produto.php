<?php
include "conexao.php";
$id = $_GET['id'];

$p = $conexao->query("SELECT * FROM produtos WHERE id=$id")->fetch_assoc();

if ($_POST) {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    $sql = "UPDATE produtos SET nome='$nome', categoria='$categoria', preco='$preco', quantidade='$quantidade'
            WHERE id=$id";

    $conexao->query($sql);
    header("Location: produtos.php");
}
?>
<html>
<body>
<h1>Editar Produto</h1>

<form method="POST">
    Nome: <input type="text" name="nome" value="<?= $p['nome'] ?>"><br><br>
    Categoria: <input type="text" name="categoria" value="<?= $p['categoria'] ?>"><br><br>
    Preço: <input type="number" step="0.01" name="preco" value="<?= $p['preco'] ?>"><br><br>
    Quantidade: <input type="number" name="quantidade" value="<?= $p['quantidade'] ?>"><br><br>
    <button type="submit">Salvar</button>
</form>

</body>
</html>
