<?php

require_once 'conexao.php';
require_once 'ContaBancaria.php';

$conta = null;
$historico = [];
$idDaConta = isset($_GET['conta_id']) ? (int)$_GET['conta_id'] : 1;

$conta = ContaBancaria::buscar($pdo, $idDaConta);

if ($conta) {
    $historico = $conta->getHistorico();
}

require 'template-extrato.php';
?>