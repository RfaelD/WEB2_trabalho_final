<?php // Recebe do controller: $imovel, $hoje, $data_visita, $observacoes (e $usuario do render) ?>

<a href="index.php?acao=catalogo" class="btn btn-secondary mb-3">← Voltar</a>

<h2><?= htmlspecialchars($imovel['nome']) ?></h2>

<table class="table table-bordered mt-3">
    <tr>
        <th class="w-25">Categoria</th>
        <td><?= htmlspecialchars($imovel['categoria']) ?></td>
    </tr>
    <tr>
        <th>Valor do aluguel</th>
        <td>R$ <?= number_format($imovel['valor'], 2, ',', '.') ?></td>
    </tr>
    <tr>
        <th>Disponibilidade</th>
        <td>
            <?php if ($imovel['disponivel']): ?>
                <span class="badge bg-success">Disponível</span>
            <?php else: ?>
                <span class="badge bg-danger">Indisponível</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php if ($imovel['descricao']): ?>
        <tr>
            <th>Descrição</th>
            <td><?= htmlspecialchars($imovel['descricao']) ?></td>
        </tr>
    <?php endif; ?>
</table>

<?php if (!$imovel['disponivel']): ?>
    <div class="alert alert-danger">Este imóvel não está disponível para visita.</div>

<?php elseif ($usuario === null): ?>
    <div class="alert alert-info">
        <a href="index.php?acao=login">Faça login</a> para agendar uma visita.
    </div>

<?php elseif ($usuario['perfil'] === 'cliente'): ?>
    <h4 class="mt-4">Agendar visita</h4>

    <!-- POST: grava no banco. O cliente NÃO vai no formulário: vem da sessão. -->
    <form action="index.php?acao=visitas_agendar" method="POST" class="caixa-form">
        <input type="hidden" name="imovel_id" value="<?= htmlspecialchars($imovel['id']) ?>">

        <div class="mb-3">
            <label class="form-label">Data da visita</label>
            <input type="date" name="data_visita" class="form-control" required
                   min="<?= htmlspecialchars($hoje) ?>" value="<?= htmlspecialchars($data_visita) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Observações (opcional)</label>
            <textarea name="observacoes" class="form-control" rows="3" maxlength="500"><?= htmlspecialchars($observacoes) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Confirmar visita</button>
    </form>

<?php else: ?>
    <div class="alert alert-secondary">
        Administrador: <a href="index.php?acao=admin_form&id=<?= htmlspecialchars($imovel['id']) ?>">editar este imóvel</a>.
    </div>
<?php endif; ?>
