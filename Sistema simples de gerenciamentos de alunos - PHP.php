<?php

const ARQUIVO = "alunos.txt";

// 1 adicionar aluno
function adicionarAluno(string $nome, float $nota1, float $nota2) {
    $linha = "$nome;$nota1;$nota2\n";
    file_put_contents(ARQUIVO, $linha, FILE_APPEND);
}

// 2 listar todos os alunos
function listarTodos() {
    if (!file_exists(ARQUIVO)) return [];
    $linhas = file(ARQUIVO, FILE_IGNORE_NEW_LINES);
    sort($linhas);
    return $linhas;
}

// 3 listar aluno específico
function listarAluno(string $nome) {
    if (!file_exists(ARQUIVO)) return null;
    $linhas = file(ARQUIVO, FILE_IGNORE_NEW_LINES);
    foreach ($linhas as $linha) {
        list($n, $nota1, $nota2) = explode(";", $linha);
        if (strcasecmp($n, $nome) == 0) {
            return [$n, $nota1, $nota2];
        }
    }
    return null;
}

// 4 excluir aluno
function excluirAluno(string $nome) {
    if (!file_exists(ARQUIVO)) return;
    $linhas = file(ARQUIVO, FILE_IGNORE_NEW_LINES);
    $novas = [];
    foreach ($linhas as $linha) {
        list($n) = explode(";", $linha);
        if (strcasecmp($n, $nome) != 0) $novas[] = $linha;
    }
    file_put_contents(ARQUIVO, implode("\n", $novas) . "\n");
}

// 5 verificar status
function verificarStatus() {
    if (!file_exists(ARQUIVO)) return [];
    $linhas = file(ARQUIVO, FILE_IGNORE_NEW_LINES);
    $status = [];
    foreach ($linhas as $linha) {
        list($nome, $nota1, $nota2) = explode(";", $linha);
        $media = ($nota1 + $nota2) / 2;
        if ($media >= 7) $situacao = "Aprovado";
        elseif ($media >= 4) $situacao = "Recuperação";
        else $situacao = "Reprovado";
        $status[] = "$nome - Média: $media - $situacao";
    }
    return $status;
}

// 6 listar alunos com média acima de um valor
function listarAlunosAcima(float $mediaMinima) {
    if (!file_exists(ARQUIVO)) return [];
    $linhas = file(ARQUIVO, FILE_IGNORE_NEW_LINES);
    $resultado = [];
    foreach ($linhas as $linha) {
        list($nome, $nota1, $nota2) = explode(";", $linha);
        $media = ($nota1 + $nota2) / 2;
        if ($media >= $mediaMinima) $resultado[] = "$nome - Média: $media";
    }
    return $resultado;
}

// 7 alterar nota de um aluno
function alterarNotaAluno(string $nome, float $nota1, float $nota2) {
    if (!file_exists(ARQUIVO)) return;
    $linhas = file(ARQUIVO, FILE_IGNORE_NEW_LINES);
    $novas = [];
    foreach ($linhas as $linha) {
        list($n) = explode(";", $linha);
        if (strcasecmp($n, $nome) == 0)
            $novas[] = "$nome;$nota1;$nota2";
        else
            $novas[] = $linha;
    }
    file_put_contents(ARQUIVO, implode("\n", $novas) . "\n");
}
?>