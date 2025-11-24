<?php
include "conexao.php";

$produtos = $conexao->query("SELECT * FROM produtos");

if ($_POST) {

    $itens = $_POST['produto'];
    $quant = $_POST['quantidade'];

    $total = 0;

    foreach ($itens as $i => $produto_id) {
        $p = $conexao->query("SELECT preco FROM produtos WHERE id=$produto_id")->fetch_assoc();
        $total += $p['preco'] * $quant[$i];
    }

    $conexao->query("INSERT INTO vendas (total) VALUES ($total)");
    $venda_id = $conexao->insert_id;

    foreach ($itens as $i => $produto_id) {
        $p = $conexao->query("SELECT preco FROM produtos WHERE id=$produto_id")->fetch_assoc();
        $preco = $p['preco'];

        $conexao->query("INSERT INTO itens_venda (venda_id, produto_id, quantidade, preco_unitario)
                         VALUES ($venda_id, $produto_id, {$quant[$i]}, $preco)");

        $conexao->query("UPDATE produtos SET quantidade = quantidade - {$quant[$i]} WHERE id=$produto_id");
    }

    header("Location: vendas.php");
}
?>
<html>
<body>
<h1>Registrar Venda</h1>

<form method="POST">
    <div id="lista">
        <div>
            Produto: 
            <select name="produto[]">
                <?php while($p = $produtos->fetch_assoc()) { ?>
                    <option value="<?= $p['id'] ?>"><?= $p['nome'] ?> (R$ <?= $p['preco'] ?>)</option>
                <?php } ?>
            </select>

            Quantidade: <input type="number" name="quantidade[]" value="1">
        </div>
    </div>

    <br>
    <button type="submit">Registrar</button>
</form>
</body>
</html>
