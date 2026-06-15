<?php

echo "<h2>Funções Numéricas</h2>";

$valor = 1578.89;

echo number_format($valor, 2, ',', '.') . "<br><br>";

echo round(4.7) . "<br>";
echo ceil(4.2) . "<br>";
echo floor(4.9) . "<br><br>";

echo abs(-50) . "<br><br>";

echo mt_rand(1, 100) . "<br><br>";

$notas = [7.5, 9.5, 6.0];

echo max($notas) . "<br>";
echo min($notas) . "<br><br>";

echo pow(2, 5) . "<br>";
echo sqrt(144) . "<br><br>";

var_dump(is_numeric("123"));
echo "<br>";

var_dump(is_int(100));
echo "<br>";

var_dump(is_float(100.50));

?>