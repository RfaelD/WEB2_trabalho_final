<?php // Recebe do controller: $imoveis (todos, inclusive os indisponíveis) ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Painel do administrador: imóveis</h2>
    <a href="index.php?acao=admin_form" class="btn btn-success">+ Novo imóvel</a>
</div>

<table class="table table-striped table-bordered">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Aluguel</th>
            <th>Disponível</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($imoveis as $imovel): ?>
            <tr>
                <td><?= htmlspecialchars($imovel['id']) ?></td>
                <td><?= htmlspecialchars($imovel['nome']) ?></td>
                <td><?= htmlspecialchars($imovel['categoria']) ?></td>
                <td>R$ <?= number_format($imovel['valor'], 2, ',', '.') ?></td>
                <td>
                    <?php if ($imovel['disponivel']): ?>
                        Sim
                    <?php else: ?>
                        Não
                    <?php endif; ?>
                </td>
                <td>
                    <a href="index.php?acao=admin_form&id=<?= htmlspecialchars($imovel['id']) ?>"
                       class="btn btn-sm btn-warning">Editar</a>

                    <!-- excluir altera o banco: POST, com confirmação no navegador -->
                    <form action="index.php?acao=admin_excluir" method="POST" class="d-inline"
                          onsubmit="return confirm('Tem certeza que deseja excluir este imóvel?');">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($imovel['id']) ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
