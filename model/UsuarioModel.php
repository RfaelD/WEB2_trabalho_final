<?php
// model/UsuarioModel.php — SQL e regras da tabela usuarios.

class UsuarioModel extends Model
{
    // Confere e-mail e senha. Devolve o usuário ou null se estiver errado.
    public function autenticar(string $email, string $senha): ?array
    {
        $stmt = $this->pdo->prepare("SELECT id, nome, perfil, senha_hash FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
            return $usuario;
        }
        return null;
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() !== false;
    }

    // Regras do cadastro. Devolve a lista de erros (vazia = tudo certo).
    public function validarCadastro(string $nome, string $email, string $senha, string $confirmar): array
    {
        $erros = [];
        if ($nome === '' || $email === '' || $senha === '') {
            $erros[] = 'Preencha todos os campos.';
        }
        if (mb_strlen($nome) > 100) {
            $erros[] = 'O nome deve ter no máximo 100 caracteres.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'E-mail inválido.';
        }
        if (strlen($senha) < 6) {
            $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        }
        if ($senha !== $confirmar) {
            $erros[] = 'As senhas não conferem.';
        }
        if (empty($erros) && $this->emailExiste($email)) {
            $erros[] = 'E-mail já cadastrado.';
        }
        return $erros;
    }

    // Todo cadastro novo é 'cliente': o perfil não vem do formulário.
    public function cadastrar(string $nome, string $email, string $senha): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuarios (perfil, nome, email, senha_hash)
             VALUES ('cliente', :nome, :email, :senha_hash)"
        );
        $stmt->execute([
            'nome'       => $nome,
            'email'      => $email,
            'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
        ]);
    }
}
