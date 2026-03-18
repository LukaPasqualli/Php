<?php

const ARQ_COMPRAS = "compras.txt";

function adicionarItem($descricao, $preco, $qtde) {
    file_put_contents(ARQ_COMPRAS, "$descricao;$preco;$qtde\n", FILE_APPEND);
}

function alterarItem($descricao, $preco, $qtde) {
    if (!file_exists(ARQ_COMPRAS)) return;
    $linhas = [];
    foreach (file(ARQ_COMPRAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($d, $p, $q) = explode(";", $linha);
        $linhas[] = ($d == $descricao) ? "$d;$preco;$qtde" : $linha;
    }
    file_put_contents(ARQ_COMPRAS, implode("\n", $linhas) . "\n");
}

function excluirItem($descricao) {
    if (!file_exists(ARQ_COMPRAS)) return;
    $linhas = array_filter(file(ARQ_COMPRAS, FILE_IGNORE_NEW_LINES), function($linha) use ($descricao) {
        return explode(";", $linha)[0] != $descricao;
    });
    file_put_contents(ARQ_COMPRAS, implode("\n", $linhas) . "\n");
}

function existeItem($descricao) {
    if (!file_exists(ARQ_COMPRAS)) return false;
    foreach (file(ARQ_COMPRAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($d) = explode(";", $linha);
        if ($d == $descricao) return true;
    }
    return false;
}

function listarItens() {
    if (!file_exists(ARQ_COMPRAS)) return [];
    return file(ARQ_COMPRAS, FILE_IGNORE_NEW_LINES);
}

function totalCompra() {
    if (!file_exists(ARQ_COMPRAS)) return 0;
    $total = 0;
    foreach (file(ARQ_COMPRAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($d, $p, $q) = explode(";", $linha);
        $total += $p * $q;
    }
    return $total;
}
?>