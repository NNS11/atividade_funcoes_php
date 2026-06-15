<?php

echo "<h2>Funções de Arrays</h2>";

$frutas = ["Maçã", "Banana", "Laranja"];

echo count($frutas) . "<br><br>";

array_push($frutas, "Uva");
print_r($frutas);

echo "<br><br>";

array_pop($frutas);
print_r($frutas);

echo "<br><br>";

array_shift($frutas);
print_r($frutas);

echo "<br><br>";

$config = [
    "usuario" => "admin",
    "senha" => "123"
];

if(array_key_exists("usuario", $config)){
    echo "Chave encontrada<br><br>";
}

if(in_array("Banana", $frutas)){
    echo "Banana encontrada<br><br>";
}

$a = ["A", "B"];
$b = ["C", "D"];

$c = array_merge($a, $b);

print_r($c);

echo "<br><br>";

print_r(array_keys($config));

echo "<br><br>";

print_r(array_values($config));

?>