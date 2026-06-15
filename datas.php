<?php

echo "<h2>Funções de Data</h2>";

$agora = new DateTime();

echo $agora->format('d/m/Y H:i:s');

echo "<br><br>";

$hoje = new DateTime();

$hoje->modify('+10 days');

echo $hoje->format('d/m/Y');

echo "<br><br>";

$nascimento = new DateTime('2009-03-26');

$intervalo = $agora->diff($nascimento);

echo "Idade: " . $intervalo->y . " anos";

echo "<br><br>";

$data = DateTime::createFromFormat('d/m/Y', '26/03/2009');

echo $data->format('Y');

?>