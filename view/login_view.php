<?php // Recebe do controller: $email (o que foi digitado, se deu erro) ?>

<div class="caixa-login">
    <h2 class="text-center mb-4">Entrar</h2>

    <form action="index.php?acao=autenticar" method="POST">
        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>

    <p class="text-center mt-3">
        Não tem conta? <a href="index.php?acao=cadastro">Cadastre-se</a><br>
        <a href="index.php?acao=catalogo">← Voltar ao catálogo</a>
    </p>
</div>
