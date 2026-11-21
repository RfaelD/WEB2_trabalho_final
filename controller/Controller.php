<?php
// controller/Controller.php classe base de todos os controllers.


abstract class Controller
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    protected function render(string $view, array $dados = []): void
    {
        $dados['base']     = $this->base();
        $dados['usuario']  = isset($_SESSION['usuario_id']) ? ['nome' => $_SESSION['nome'], 'perfil' => $_SESSION['perfil']]
            : null;
        $dados['mensagem'] = $_SESSION['mensagem'] ?? null;
        unset($_SESSION['mensagem']); // a mensagem aparece uma vez só

        extract($dados);
        require __DIR__ . '/../view/cabecalho_view.php';
        require __DIR__ . '/../view/' . $view . '_view.php';
        require __DIR__ . '/../view/rodape_view.php';
    }

    // Manda o navegador para outra ação (padrão POST, redirect, GET).
    protected function redirecionar(string $acao, array $parametros = []): void
    {
        $url = $this->base() . 'index.php?acao=' . $acao;
        foreach ($parametros as $nome => $valor) {
            $url .= '&' . $nome . '=' . urlencode((string) $valor);
        }
        header('Location: ' . $url);
        exit;
    }

    // Guarda uma mensagem na sessão para a próxima tela
    protected function mensagem(string $tipo, string $texto): void
    {
        $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    // Guarda o que foi digitado para o formulário voltar preenchido depois de um erro
    protected function guardarDigitado(array $dados): void
    {
        $_SESSION['digitado'] = $dados;
    }

    // Lê (e apaga) o que foi guardado por guardarDigitado()
    protected function pegarDigitado(): array
    {
        $dados = $_SESSION['digitado'] ?? [];
        unset($_SESSION['digitado']);
        return $dados;
    }

    // Controle de acesso 1: precisa estar logado.
    protected function exigirLogin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            $this->mensagem('danger', 'Faça login para acessar esta página.');
            $this->redirecionar('login');
        }
    }

    // Controle de acesso 2: precisa ter o perfil certo ('cliente' ou 'admin').
    protected function exigirPerfil(string $perfil): void
    {
        $this->exigirLogin();
        if ($_SESSION['perfil'] !== $perfil) {
            if ($perfil === 'admin') {
                $this->mensagem('danger', 'Acesso restrito a administradores.');
            } else {
                $this->mensagem('danger', 'Esta página é só para clientes.');
            }
            $this->redirecionar('catalogo');
        }
    }

    // Alterações só por POST. Se alguém abrir pelo endereço (GET), volta ao catálogo.
    protected function exigirPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('catalogo');
        }
    }

    // Pasta onde o index.php está (ex.: "/" ou "/quadrivago/").
    // Deixa os links e o CSS certos mesmo se o projeto estiver numa subpasta.
    protected function base(): string
    {
        $pasta = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        return rtrim($pasta, '/') . '/';
    }
}
