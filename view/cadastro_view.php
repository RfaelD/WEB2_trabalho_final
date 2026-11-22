<?php // Recebe do controller: $nome, $email (o que foi digitado, se deu erro) ?>

<div class="caixa-login">
    <h2 class="text-center mb-4">Criar conta</h2>

    <!-- O perfil não é campo do formulário: o servidor grava sempre 'cliente'. -->
    <form action="index.php?acao=cadastrar" method="POST">
        <div class="mb-3">
            <label class="form-label">Nome completo</label>
            <input type="text" name="nome" class="form-control" required maxlength="100" value="<?= htmlspecialchars($nome) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required maxlength="120" value="<?= htmlspecialchars($email) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Senha (mínimo 6 caracteres)</label>
            <input type="password" name="senha" class="form-control" required minlength="6">
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmar senha</label>
            <input type="password" name="confirmar_senha" class="form-control" required minlength="6">
        </div>

        <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
    </form>

    <p class="text-center mt-3">
        Já tem conta? <a href="index.php?acao=login">Entrar</a><br>
        <a href="index.php?acao=catalogo">← Voltar ao catálogo</a>
    </p>
</div>
