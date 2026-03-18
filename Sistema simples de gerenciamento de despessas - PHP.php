<?php

const ARQ_DESPESAS = "despesasAno.txt";

function adicionarDespesa($descricao, $mes, $valor) {
    file_put_contents(ARQ_DESPESAS, "$descricao;$mes;$valor\n", FILE_APPEND);
}

function excluirDespesa($descricao, $mes) {
    if (!file_exists(ARQ_DESPESAS)) return;
    $linhas = array_filter(file(ARQ_DESPESAS, FILE_IGNORE_NEW_LINES), function($linha) use ($descricao, $mes) {
        list($d, $m) = explode(";", $linha);
        return !($d == $descricao && $m == $mes);
    });
    file_put_contents(ARQ_DESPESAS, implode("\n", $linhas) . "\n");
}

function existeDespesa($descricao, $mes) {
    if (!file_exists(ARQ_DESPESAS)) return false;
    foreach (file(ARQ_DESPESAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($d, $m) = explode(";", $linha);
        if ($d == $descricao && $m == $mes) return true;
    }
    return false;
}

function alteraValorDespesa($descricao, $mes, $valor) {
    if (!file_exists(ARQ_DESPESAS)) return;
    $linhas = [];
    foreach (file(ARQ_DESPESAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($d, $m, $v) = explode(";", $linha);
        $linhas[] = ($d == $descricao && $m == $mes) ? "$d;$m;$valor" : $linha;
    }
    file_put_contents(ARQ_DESPESAS, implode("\n", $linhas) . "\n");
}

function listarDespesas($mes) {
    if (!file_exists(ARQ_DESPESAS)) return ["total" => 0, "lista" => []];
    $total = 0; $saida = [];
    foreach (file(ARQ_DESPESAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($d, $m, $v) = explode(";", $linha);
        if ($m == $mes) {
            $saida[] = "$d - R$$v";
            $total += $v;
        }
    }
    return ["total" => $total, "lista" => $saida];
}

function mediaGastos() {
    if (!file_exists(ARQ_DESPESAS)) return 0;
    $soma = 0; $count = 0;
    foreach (file(ARQ_DESPESAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($d, $m, $v) = explode(";", $linha);
        $soma += $v; $count++;
    }
    return $count > 0 ? $soma / $count : 0;
}
?>