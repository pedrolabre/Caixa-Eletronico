<?php

require_once 'conexao.php';
require_once 'ContaBancaria.php';

$mensagemParaUsuario = '';
$conta = null;
$historico = []; 
$idDaConta = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $valor = (float) $_POST['valor'];
    $operacao = $_POST['operacao'];

    $conta = ContaBancaria::buscar($pdo, $idDaConta);

    if ($conta) {
        if ($operacao == 'depositar') {
            if ($conta->depositar($valor)) {
                $mensagemParaUsuario = "Depósito de R$ " . number_format($valor, 2, ',', '.') . " realizado com sucesso!";
            } else {
                $mensagemParaUsuario = "Valor de depósito inválido.";
            }
        } elseif ($operacao == 'sacar') {
            if ($conta->sacar($valor)) {
                 $mensagemParaUsuario = "Saque de R$ " . number_format($valor, 2, ',', '.') . " realizado com sucesso!";
            } else {
                 $mensagemParaUsuario = "Saldo insuficiente ou valor de saque inválido.";
            }
        }
    } else {
        $mensagemParaUsuario = "ERRO: Conta não encontrada.";
    }
}

$conta = ContaBancaria::buscar($pdo, $idDaConta);

if ($conta) {
    $historico = $conta->getHistorico();
}

require 'template-caixa.php';
?>