<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extrato da Conta</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php if ($conta): ?>
            <h1>Extrato de Movimentações</h1>

            <div class="info-box">
                <p><strong>Titular:</strong> <?php echo htmlspecialchars($conta->getTitular()); ?></p>
                <p><strong>Saldo Atual: R$ <?php echo number_format($conta->getSaldo(), 2, ',', '.'); ?></strong></p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Valor (R$)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($historico)): ?>
                        <?php foreach ($historico as $mov): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i:s', strtotime($mov['data_movimentacao'])); ?></td>
                                <td><?php echo htmlspecialchars($mov['tipo']); ?></td>
                                <td class="<?php echo $mov['tipo'] == 'DEPOSITO' ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo ($mov['tipo'] == 'DEPOSITO' ? '+' : '-') . ' ' . number_format($mov['valor'], 2, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" style="text-align: center;">Nenhuma movimentação encontrada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <a href="index.php" class="btn btn-secondary" style="margin-top: 20px;">Voltar para Operações</a>

        <?php else: ?>
            <h1>Erro</h1>
            <p class="alert alert-danger">Conta não encontrada.</p>
            <a href="index.php" class="btn btn-secondary" style="margin-top: 20px;">Voltar</a>
        <?php endif; ?>
    </div>
</body>
</html>