<?php

$dados_brutos = [
    'nome' => '   nicolas nunes schweigardt   ',
    'email' => 'NICOLAS@EMAIL.COM',
    'nasc' => '26/03/2009',
    'compras' => '150.00,200.50,99.90,300.00,50.00'
];

$nome_limpo = trim($dados_brutos['nome']);

$nome_formatado = ucwords(strtolower($nome_limpo));

$email_limpo = strtolower($dados_brutos['email']);

$compras_array = explode(',', $dados_brutos['compras']);

$hoje = new DateTime();

$data_nascimento = DateTime::createFromFormat(
    'd/m/Y',
    $dados_brutos['nasc']
);

$idade = $hoje->diff($data_nascimento)->y;

$total_compras = count($compras_array);

$valor_total = array_sum($compras_array);

$maior = max($compras_array);

$menor = min($compras_array);

$media = round($valor_total / $total_compras, 2);

echo "<h2>Relatório do Cliente</h2>";

echo sprintf(
    "Nome: %s <br>Email: %s <br>Idade: %d anos <br><br>",
    $nome_formatado,
    $email_limpo,
    $idade
);

echo "Total de pedidos: $total_compras <br>";

echo "Valor total gasto: R$ " .
number_format($valor_total, 2, ',', '.') .
"<br>";

echo "Média por pedido: R$ " .
number_format($media, 2, ',', '.') .
"<br>";

echo "Maior compra: R$ " .
number_format($maior, 2, ',', '.') .
"<br>";

echo "Menor compra: R$ " .
number_format($menor, 2, ',', '.');

?>