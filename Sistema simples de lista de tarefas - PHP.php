<?php

const ARQ_TAREFAS = "tarefas.txt";

function adicionarTarefa($usuario, $descricao) {
    file_put_contents(ARQ_TAREFAS, "$usuario;$descricao;0\n", FILE_APPEND);
}

function listarTarefas($usuario) {
    if (!file_exists(ARQ_TAREFAS)) return [];
    $resultado = [];
    foreach (file(ARQ_TAREFAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($u, $d, $c) = explode(";", $linha);
        if ($u == $usuario) $resultado[] = "$d - " . ($c ? "Concluída" : "Pendente");
    }
    return $resultado;
}

function marcarConcluida($usuario, $descricao) {
    if (!file_exists(ARQ_TAREFAS)) return;
    $linhas = [];
    foreach (file(ARQ_TAREFAS, FILE_IGNORE_NEW_LINES) as $linha) {
        list($u, $d, $c) = explode(";", $linha);
        $linhas[] = ($u == $usuario && $d == $descricao) ? "$u;$d;1" : $linha;
    }
    file_put_contents(ARQ_TAREFAS, implode("\n", $linhas) . "\n");
}

function excluirTarefa($usuario, $descricao) {
    if (!file_exists(ARQ_TAREFAS)) return;
    $linhas = array_filter(file(ARQ_TAREFAS, FILE_IGNORE_NEW_LINES), function($linha) use ($usuario, $descricao) {
        list($u, $d) = explode(";", $linha);
        return !($u == $usuario && $d == $descricao);
    });
    file_put_contents(ARQ_TAREFAS, implode("\n", $linhas) . "\n");
}
?>