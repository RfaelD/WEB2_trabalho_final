<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quadrivago - Catálogo de Imóveis</title>
    <base href="<?= htmlspecialchars($base) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<header class="bg-secondary">
    <div class="container d-flex justify-content-between align-items-center py-3">
        <a href="index.php?acao=catalogo" class="logo text-white">Quadrivago</a>

        <nav class="menu">
            <?php if ($usuario === null): ?>
                <a href="index.php?acao=catalogo">Catálogo</a> |
                <a href="index.php?acao=login">Entrar</a> |
                <a href="index.php?acao=cadastro">Cadastre-se</a>
            <?php elseif ($usuario['perfil'] === 'admin'): ?>
                <span>Olá, <?= htmlspecialchars($usuario['nome']) ?></span> |
                <a href="index.php?acao=catalogo">Catálogo</a> |
                <a href="index.php?acao=admin">Painel</a> |
                <a href="index.php?acao=logout">Sair</a>
            <?php else: ?>
                <span>Olá, <?= htmlspecialchars($usuario['nome']) ?></span> |
                <a href="index.php?acao=catalogo">Catálogo</a> |
                <a href="index.php?acao=visitas">Minhas solicitações</a> |
                <a href="index.php?acao=logout">Sair</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container flex-grow-1 my-4">

    <?php if ($mensagem !== null): ?>
        <div class="alert alert-<?= htmlspecialchars($mensagem['tipo']) ?>">
            <?= htmlspecialchars($mensagem['texto']) ?>
        </div>
    <?php endif; ?>
