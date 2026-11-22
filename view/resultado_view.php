<?php // Recebe do controller: $visita ?>

<div class="caixa-comprovante">
    <div class="card shadow-sm">
        <div class="card-header text-white text-center py-3 bg-success">
            <h3 class="mb-0">✓ Comprovante de visita</h3>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th class="w-50">Protocolo</th>
                    <td><strong><?= htmlspecialchars($visita['protocolo']) ?></strong></td>
                </tr>
                <tr>
                    <th>Imóvel</th>
                    <td><?= htmlspecialchars($visita['imovel_nome']) ?></td>
                </tr>
                <tr>
                    <th>Valor do aluguel</th>
                    <td>R$ <?= number_format($visita['valor'], 2, ',', '.') ?></td>
                </tr>
                <tr>
                    <th>Data da visita</th>
                    <td><?= htmlspecialchars($visita['data_br']) ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><?= htmlspecialchars($visita['status']) ?></td>
                </tr>
                <?php if ($visita['observacoes']): ?>
                    <tr>
                        <th>Observações</th>
                        <td><?= htmlspecialchars($visita['observacoes']) ?></td>
                    </tr>
                <?php endif; ?>
            </table>

            <a href="index.php?acao=visitas" class="btn btn-primary">Minhas solicitações</a>
            <a href="index.php?acao=catalogo" class="btn btn-secondary">Voltar ao catálogo</a>
        </div>
    </div>
</div>
