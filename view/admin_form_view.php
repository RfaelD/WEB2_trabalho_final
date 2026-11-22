<?php // Recebe do controller: $imovel (vazio no cadastro, preenchido na edição), $categorias ?>

<div class="caixa-form">

    <?php if ($imovel['id']): ?>
        <h2 class="mb-3">Editar imóvel #<?= htmlspecialchars($imovel['id']) ?></h2>
    <?php else: ?>
        <h2 class="mb-3">Novo imóvel</h2>
    <?php endif; ?>

    <form action="index.php?acao=admin_salvar" method="POST">

        <!-- só na edição: o id vai escondido para o UPDATE saber qual imóvel alterar -->
        <?php if ($imovel['id']): ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars($imovel['id']) ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" required maxlength="100"
                   value="<?= htmlspecialchars($imovel['nome']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Categoria</label>
            <select name="categoria" class="form-select">
                <?php foreach ($categorias as $cat): ?>
                    <?php if ($cat === $imovel['categoria']): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" selected><?= htmlspecialchars($cat) ?></option>
                    <?php else: ?>
                        <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Valor do aluguel (R$)</label>
            <input type="number" name="valor" class="form-control" required min="0.01" step="0.01"
                   value="<?= htmlspecialchars($imovel['valor']) ?>">
        </div>

        <div class="form-check mb-3">
            <?php if ($imovel['disponivel']): ?>
                <input type="checkbox" name="disponivel" value="1" class="form-check-input" id="disponivel" checked>
            <?php else: ?>
                <input type="checkbox" name="disponivel" value="1" class="form-check-input" id="disponivel">
            <?php endif; ?>
            <label class="form-check-label" for="disponivel">Disponível para visita</label>
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição (opcional)</label>
            <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($imovel['descricao']) ?></textarea>
        </div>

        <?php if ($imovel['id']): ?>
            <button type="submit" class="btn btn-primary">Salvar alterações</button>
        <?php else: ?>
            <button type="submit" class="btn btn-primary">Cadastrar imóvel</button>
        <?php endif; ?>
        <a href="index.php?acao=admin" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
