<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caixa Eletrônico</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Caixa Eletrônico</h1>

        <div class="info-box">
            <h3>Saldo da Conta</h3>
            <?php if ($conta): ?>
                <p>
                    <strong>Titular:</strong> 
                    <?php echo htmlspecialchars($conta->getTitular()); ?>
                </p>
                <p>
                    <strong>Saldo Atual: R$</strong> 
                    <?php echo number_format($conta->getSaldo(), 2, ',', '.'); ?>
                </p>
                
                <a href="extrato.php?conta_id=<?php echo $idDaConta; ?>" class="btn btn-secondary" style="margin-top: 10px; width: auto; display: inline-block;">Ver Extrato Completo</a>

            <?php else: ?>
                <p class="alert alert-danger">Conta com ID <?php echo $idDaConta; ?> não foi encontrada.</p>
            <?php endif; ?>
        </div>

        <?php if ($mensagemParaUsuario): ?>
            <div class="alert <?php echo strpos($mensagemParaUsuario, 'sucesso') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $mensagemParaUsuario; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($conta): ?>
            <form method="POST" action="index.php">
                <h3>Realizar Operação</h3>
                
                <label for="valor">Valor (R$):</label>
                <input type="number" id="valor" name="valor" step="0.01" required placeholder="Ex: 50.00">
                
                <label for="operacao">Operação:</label>
                <select name="operacao" id="operacao">
                    <option value="depositar">Depositar</option>
                    <option value="sacar">Sacar</option>
                </select>
      
                <button type="submit">Confirmar Operação</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>