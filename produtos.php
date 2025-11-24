<?php
include "conexao.php";
$result = $conexao->query("SELECT * FROM produtos");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Produtos</title>
</head>
<body>
<h1>Produtos</h1>
<a href="adicionar_produto.php">Adicionar Produto</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Categoria</th>
        <th>Preço</th>
        <th>Estoque</th>
        <th>Ações</th>
    </tr>

<?php while ($p = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['nome'] ?></td>
        <td><?= $p['categoria'] ?></td>
        <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
        <td><?= $p['quantidade'] ?></td>
        <td>
            <a href="editar_produto.php?id=<?= $p['id'] ?>">Editar</a>
            |
            <a href="deletar_produto.php?id=<?= $p['id'] ?>">Excluir</a>
        </td>
    </tr>
<?php } ?>
</table>
</body>
</html>
