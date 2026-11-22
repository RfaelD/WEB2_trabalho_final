<?php // Recebe do controller: $imoveis, $categoria, $categorias ?>

<h2 class="mb-3">Catálogo de imóveis</h2>

<!-- filtro por categoria (GET, só consulta) -->
<div class="mb-2">
    <a href="index.php?acao=catalogo&categoria=Todos" class="btn btn-outline-primary">Todos</a>
    <?php foreach ($categorias as $cat): ?>
        <a href="index.php?acao=catalogo&categoria=<?= htmlspecialchars($cat) ?>" class="btn btn-outline-primary">
            <?= htmlspecialchars($cat) ?>
        </a>
    <?php endforeach; ?>
</div>
<p class="text-muted">Mostrando: <strong><?= htmlspecialchars($categoria) ?></strong></p>

<?php if (empty($imoveis)): ?>
    <p>Nenhum imóvel nesta categoria.</p>
<?php else: ?>
    <table class="table table-striped table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Aluguel</th>
                <th>Disponibilidade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($imoveis as $imovel): ?>
                <tr>
                    <td><?= htmlspecialchars($imovel['nome']) ?></td>
                    <td><?= htmlspecialchars($imovel['categoria']) ?></td>
                    <td>R$ <?= number_format($imovel['valor'], 2, ',', '.') ?></td>
                    <td>
                        <?php if ($imovel['disponivel']): ?>
                            <span class="badge bg-success">Disponível</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Indisponível</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-primary"
                           href="index.php?acao=detalhes&id=<?= htmlspecialchars($imovel['id']) ?>">Ver detalhes</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
