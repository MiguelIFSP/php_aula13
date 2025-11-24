<?php
include "conexao.php";
$vendas = $conexao->query("SELECT * FROM vendas ORDER BY id DESC");
?>
<html>
<body>
<h1>Vendas</h1>
<a href="registrar_venda.php">Registrar Nova Venda</a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Total</th>
    <th>Data</th>
</tr>

<?php while($v = $vendas->fetch_assoc()) { ?>
<tr>
    <td><?= $v['id'] ?></td>
    <td>R$ <?= number_format($v['total'], 2, ',', '.') ?></td>
    <td><?= $v['data_venda'] ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>
