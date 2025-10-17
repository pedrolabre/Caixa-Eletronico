<?php

class ContaBancaria
{
    private $pdo;
    private $id;
    private $titular;
    private $saldoAtual;

    private function __construct($pdo, $id, $titular, $saldo)
    {
        $this->pdo = $pdo;
        $this->id = $id;
        $this->titular = $titular;
        $this->saldoAtual = $saldo;
    }

    public static function buscar($pdo, $id)
    {
        $sql = "SELECT * FROM contas WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $dadosConta = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dadosConta) {
            return new self($pdo, $dadosConta['id'], $dadosConta['titular'], $dadosConta['saldo']);
        }
        return null;
    }
    
    public function getTitular() { return $this->titular; }
    public function getSaldo() { return $this->saldoAtual; }

    public function depositar($valor)
    {
        if ($valor <= 0) {
            return false;
        }
        $this->saldoAtual += $valor;
        $this->atualizarSaldoNoBanco();
        $this->registrarMovimentacao('DEPOSITO', $valor);
        return true;
    }

    public function sacar($valor)
    {
        if ($valor > 0 && $valor <= $this->saldoAtual) {
            $this->saldoAtual -= $valor;
            $this->atualizarSaldoNoBanco();
            $this->registrarMovimentacao('SAQUE', $valor);
            return true;
        } else {
            return false;
        }
    }
    
    private function atualizarSaldoNoBanco()
    {
        $sql = "UPDATE contas SET saldo = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->saldoAtual, $this->id]);
    }


    private function registrarMovimentacao($tipo, $valor)
    {
        $sql = "INSERT INTO movimentacoes (conta_id, tipo, valor) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->id, $tipo, $valor]);
    }


    public function getHistorico()
    {

        $sql = "SELECT * FROM movimentacoes WHERE conta_id = ? ORDER BY data_movimentacao DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }
}
?>