<?php

session_start();
date_default_timezone_set('America/Sao_Paulo');

spl_autoload_register(function (string $classe): void {
    foreach (['model', 'controller'] as $pasta) {
        $arquivo = __DIR__ . "/$pasta/$classe.php";
        if (file_exists($arquivo)) {
            require $arquivo;
            return;
        }
    }
});

require __DIR__ . '/config/conexao.php';

$acao = $_GET['acao'] ?? 'catalogo';

try {
    match ($acao) {
        // visitante (público)
        'catalogo'          => (new ImovelController($pdo))->catalogo(),
        'detalhes'          => (new ImovelController($pdo))->detalhes(),
        'login'             => (new AuthController($pdo))->login(),
        'autenticar'        => (new AuthController($pdo))->autenticar(),
        'cadastro'          => (new AuthController($pdo))->cadastro(),
        'cadastrar'         => (new AuthController($pdo))->cadastrar(),
        'logout'            => (new AuthController($pdo))->logout(),

        // cliente
        'visitas'           => (new VisitaController($pdo))->minhas(),
        'visitas_agendar'   => (new VisitaController($pdo))->agendar(),
        'visitas_resultado' => (new VisitaController($pdo))->resultado(),
        'visitas_cancelar'  => (new VisitaController($pdo))->cancelar(),

        // administrador
        'admin'             => (new AdminController($pdo))->listar(),
        'admin_form'        => (new AdminController($pdo))->formulario(),
        'admin_salvar'      => (new AdminController($pdo))->salvar(),
        'admin_excluir'     => (new AdminController($pdo))->excluir(),

        default             => (new ImovelController($pdo))->catalogo(),
    };
} catch (PDOException $e) {
    http_response_code(500);
    die('Erro no banco de dados. Tente novamente mais tarde.');
}
