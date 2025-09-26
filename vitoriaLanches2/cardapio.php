<h2>Cardápio Vitória Lanches</h2>
 
<?php
include("funcoes.php");
 
$produtos = listarProdutos();
 
if (count($produtos) > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>Produto</th>
            <th>Descrição</th>
            <th>Preço (R$)</th>
          </tr>";
 
    foreach ($produtos as $p) {
        echo "<tr>";
        echo "<td>" . $p['tb_produto_nome'] . "</td>";
        echo "<td>" . $p['tb_produto_desc'] . "</td>";
        echo "<td>" . number_format($p['tb_produto_preco_unit'], 2, ',', '.') . "</td>";
        echo "</tr>";
    }
 
    echo "</table>";
} else {
    echo "<p>Não há produtos cadastrados.</p>";
}
?>
 
 