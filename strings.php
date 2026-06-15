<?php

echo "<h2>Funções de Strings</h2>";

$texto = "Neymar é o melhor";

echo "strlen: " . strlen($texto) . "<br><br>";

$frase = "Eu gosto de pizza";
echo str_replace("pizza", "hambúrguer", $frase) . "<br><br>";

$email = "neymar@email.com";

echo "Usuário: " . substr($email, 0, 6) . "<br>";
echo "Domínio: " . substr($email, 7) . "<br><br>";

echo strtolower("OLÁ MUNDO") . "<br>";
echo strtoupper("olá mundo") . "<br><br>";

echo ucfirst("nicolas") . "<br><br>";

$nome = "   Nicolas   ";
echo trim($nome) . "<br><br>";

$data = "26-03-2009";
$partes = explode("-", $data);
echo "Dia: " . $partes[0] . "<br><br>";

$frutas = ["Maçã", "Banana", "Laranja"];
echo implode(", ", $frutas) . "<br><br>";

$frase2 = "Neymar joga muito";
$posicao = strpos($frase2, "Neymar");

if ($posicao !== false) {
    echo "Encontrado na posição $posicao <br><br>";
}

echo sprintf("Meu nome é %s e tenho %d anos", "Nicolas", 17);

?>