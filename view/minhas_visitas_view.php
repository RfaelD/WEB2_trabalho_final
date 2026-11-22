<?php // Recebe do controller: $visitas (só as do cliente logado) ?>

<h2 class="mb-3">Minhas solicitações de visita</h2>

<?php if (empty($visitas)): ?>
    <p>Você ainda não agendou nenhuma visita.</p>
<?php else: ?>
    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>Protocolo</th>
                <th>Imóvel</th>
                <th>Aluguel</th>
                <th>Data da visita</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($visitas as $visita): ?>
                <tr>
                    <td><?= htmlspecialchars($visita['protocolo']) ?></td>
                    <td><?= htmlspecialchars($visita['imovel_nome']) ?></td>
                    <td>R$ <?= number_format($visita['valor'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($visita['data_br']) ?></td>
                    <td>
                        <?php if ($visita['status'] === 'pendente'): ?>
                            <span class="badge bg-warning text-dark">pendente</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?= htmlspecialchars($visita['status']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-primary"
                           href="index.php?acao=detalhes&id=<?= htmlspecialchars($visita['imovel_id']) ?>">Ver imóvel</a>

                        <?php if ($visita['status'] === 'pendente'): ?>
                            <!-- cancelar altera o banco: POST, com confirmação no navegador -->
                            <form action="index.php?acao=visitas_cancelar" method="POST" class="d-inline"
                                  onsubmit="return confirm('Cancelar esta visita?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($visita['id']) ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Cancelar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<a href="index.php?acao=catalogo" class="btn btn-secondary">← Voltar ao catálogo</a>
