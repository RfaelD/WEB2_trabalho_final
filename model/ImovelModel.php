<?php
// model/ImovelModel.php — SQL e regras da tabela imoveis.

class ImovelModel extends Model
{
    // categorias aceitas pelo sistema
    public const CATEGORIAS = ['Casa', 'Apartamento', 'Sala-Comercial'];

    // Lista todos os imóveis ou só os de uma categoria.
    public function listar(string $categoria = 'Todos'): array
    {
        if ($categoria === 'Todos') {
            $stmt = $this->pdo->prepare("SELECT * FROM imoveis ORDER BY id");
            $stmt->execute();
        } else {
            $stmt = $this->pdo->prepare("SELECT * FROM imoveis WHERE categoria = :categoria ORDER BY id");
            $stmt->execute(['categoria' => $categoria]);
        }
        return $stmt->fetchAll();
    }

    // Devolve um imóvel ou null se o id não existir.
    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM imoveis WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $imovel = $stmt->fetch();
        return $imovel ?: null;
    }

    // Regras do formulário de imóvel. Devolve a lista de erros (vazia = válido).
    public function validar(array $dados): array
    {
        $erros = [];
        if ($dados['nome'] === '') {
            $erros[] = 'Informe o nome do imóvel.';
        }
        if (mb_strlen($dados['nome']) > 100) {
            $erros[] = 'O nome deve ter no máximo 100 caracteres.';
        }
        if (!in_array($dados['categoria'], self::CATEGORIAS, true)) {
            $erros[] = 'Escolha uma categoria válida.';
        }
        if (!is_numeric($dados['valor']) || $dados['valor'] <= 0) {
            $erros[] = 'Informe um valor maior que zero.';
        }
        return $erros;
    }

    public function inserir(array $dados): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO imoveis (nome, categoria, valor, disponivel, descricao)
             VALUES (:nome, :categoria, :valor, :disponivel, :descricao)"
        );
        $stmt->execute([
            'nome'       => $dados['nome'],
            'categoria'  => $dados['categoria'],
            'valor'      => $dados['valor'],
            'disponivel' => $dados['disponivel'],
            'descricao'  => $dados['descricao'],
        ]);
    }

    public function atualizar(int $id, array $dados): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE imoveis
                SET nome = :nome, categoria = :categoria, valor = :valor,
                    disponivel = :disponivel, descricao = :descricao
              WHERE id = :id"
        );
        $stmt->execute([
            'nome'       => $dados['nome'],
            'categoria'  => $dados['categoria'],
            'valor'      => $dados['valor'],
            'disponivel' => $dados['disponivel'],
            'descricao'  => $dados['descricao'],
            'id'         => $id,
        ]);
    }

    // Regra: imóvel com visitas não pode ser excluído (guarda o histórico dos clientes).
    public function temVisitas(int $id): bool
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM visitas WHERE imovel_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    public function excluir(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM imoveis WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
