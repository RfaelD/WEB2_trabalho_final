<?php
// controller/AuthController.php — login, cadastro e logout.

class AuthController extends Controller
{
    // GET ?acao=login — mostra o formulário de login
    public function login(): void
    {
        $this->mandarLogadoParaInicio();
        $digitado = $this->pegarDigitado();
        $this->render('login', ['email' => $digitado['email'] ?? '']);
    }

    // POST ?acao=autenticar — confere e-mail e senha
    public function autenticar(): void
    {
        $this->exigirPost();
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuarioModel = new UsuarioModel($this->pdo);
        $usuario = $usuarioModel->autenticar($email, $senha);

        if ($usuario === null) {
            $this->mensagem('danger', 'E-mail ou senha inválidos.');
            $this->guardarDigitado(['email' => $email]);
            $this->redirecionar('login');
        }

        session_regenerate_id(true); // novo id de sessão depois do login
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome']       = $usuario['nome'];
        $_SESSION['perfil']     = $usuario['perfil']; // o perfil vem do banco, nunca do formulário

        $this->mensagem('success', 'Olá, ' . $usuario['nome'] . '!');
        $this->mandarLogadoParaInicio();
    }

    // GET ?acao=cadastro — mostra o formulário de cadastro
    public function cadastro(): void
    {
        $this->mandarLogadoParaInicio();
        $digitado = $this->pegarDigitado();
        $this->render('cadastro', [
            'nome'  => $digitado['nome'] ?? '',
            'email' => $digitado['email'] ?? '',
        ]);
    }

    // POST ?acao=cadastrar — cria a conta (sempre como cliente)
    public function cadastrar(): void
    {
        $this->exigirPost();
        $nome      = trim($_POST['nome'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $senha     = $_POST['senha'] ?? '';
        $confirmar = $_POST['confirmar_senha'] ?? '';

        $usuarioModel = new UsuarioModel($this->pdo);
        $erros = $usuarioModel->validarCadastro($nome, $email, $senha, $confirmar);

        if (!empty($erros)) {
            $this->mensagem('danger', implode(' ', $erros));
            $this->guardarDigitado(['nome' => $nome, 'email' => $email]);
            $this->redirecionar('cadastro');
        }

        $usuarioModel->cadastrar($nome, $email, $senha);
        $this->mensagem('success', 'Conta criada com sucesso. Faça login.');
        $this->redirecionar('login');
    }

    // GET ?acao=logout — sai da conta
    public function logout(): void
    {
        $_SESSION = [];               // apaga usuario_id, nome e perfil
        session_regenerate_id(true);  // o id antigo da sessão deixa de valer
        $this->mensagem('success', 'Você saiu da conta.');
        $this->redirecionar('catalogo');
    }

    // Quem já está logado não precisa ver login/cadastro.
    private function mandarLogadoParaInicio(): void
    {
        if (isset($_SESSION['usuario_id'])) {
            if ($_SESSION['perfil'] === 'admin') {
                $this->redirecionar('admin');
            }
            $this->redirecionar('catalogo');
        }
    }
}
