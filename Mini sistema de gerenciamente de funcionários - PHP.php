<?php

const ARQ_FUNC = "funcionarios.txt";

function adicionarFuncionario($nome, $cargo, $salario, $ativo = 1) {
    file_put_contents(ARQ_FUNC, "$nome;$cargo;$salario;$ativo\n", FILE_APPEND);
}

function listarFuncionarios($cargo = "ALL") {
    if (!file_exists(ARQ_FUNC)) return [];
    $saida = [];
    foreach (file(ARQ_FUNC, FILE_IGNORE_NEW_LINES) as $linha) {
        list($n, $c, $s, $a) = explode(";", $linha);
        if ($cargo == "ALL" || $c == $cargo)
            $saida[] = "$n - $c - R$$s - " . ($a ? "Ativo" : "Inativo");
    }
    return $saida;
}

function inativarFuncionario($nome) {
    alterarStatus($nome, 0);
}

function ativarFuncionario($nome) {
    alterarStatus($nome, 1);
}

function alterarStatus($nome, $novoStatus) {
    if (!file_exists(ARQ_FUNC)) return;
    $linhas = [];
    foreach (file(ARQ_FUNC, FILE_IGNORE_NEW_LINES) as $linha) {
        list($n, $c, $s, $a) = explode(";", $linha);
        $linhas[] = ($n == $nome) ? "$n;$c;$s;$novoStatus" : $linha;
    }
    file_put_contents(ARQ_FUNC, implode("\n", $linhas) . "\n");
}

function listarPorStatus($ativo) {
    if (!file_exists(ARQ_FUNC)) return [];
    $saida = [];
    foreach (file(ARQ_FUNC, FILE_IGNORE_NEW_LINES) as $linha) {
        list($n, $c, $s, $a) = explode(";", $linha);
        if ($a == $ativo)
            $saida[] = "$n - $c - R$$s - " . ($a ? "Ativo" : "Inativo");
    }
    return $saida;
}

function aumentarSalario() {
    if (!file_exists(ARQ_FUNC)) return;
    $linhas = [];
    foreach (file(ARQ_FUNC, FILE_IGNORE_NEW_LINES) as $linha) {
        list($n, $c, $s, $a) = explode(";", $linha);
        $s = (float)$s;
        if ($c == "ADM") $s *= 1.10;
        elseif ($c == "GER") $s *= 1.05;
        $linhas[] = "$n;$c;$s;$a";
    }
    file_put_contents(ARQ_FUNC, implode("\n", $linhas) . "\n");
}
?>