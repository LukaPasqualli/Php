<?php
function ordenarArray(&$arrayNumeros, $tipoOrdenacao) {
    if($tipoOrdenacao == 'C') {
        sort($arrayNumeros);
        echo "Array ordenado crescentemente:<br>";
    } elseif($tipoOrdenacao == 'D') {
        rsort($arrayNumeros);
        echo "Array ordenado decrescentemente:<br>";
    } else {
        echo "Tipo de ordenação inválido! Use 'C' ou 'D'<br>";
        return;
    }
    
    foreach($arrayNumeros as $numero) {
        echo $numero . " ";
    }
}

// Programa principal
$numeros = [45, 12, 78, 23, 56];

// Simulando entrada do usuário
$letraOrdenacao = 'C'; // Pode ser 'C' ou 'D'

ordenarArray($numeros, $letraOrdenacao);

?>