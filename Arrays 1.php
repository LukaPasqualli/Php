<?php
function mostrarValorPorChave($arrayProduto, $chaveDigitada) {
    if(array_key_exists($chaveDigitada, $arrayProduto)) {
        echo "Valor da chave '$chaveDigitada': " . $arrayProduto[$chaveDigitada];
    } else {
        echo "Chave não encontrada";
    }
}

// Programa principal
$produto = [
    "nome" => "Monitor",
    "preço" => 600.00,
    "estoque" => 8,
    "marca" => "LG"
];

// Simulando entrada do usuário
$chaveDigitada = "marca";

mostrarValorPorChave($produto, $chaveDigitada);
?>