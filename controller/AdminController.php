<?php
// controller/AdminController.php — CRUD de imóveis do administrador.
// Todas as ações começam com exigirPerfil('admin').

class AdminController extends Controller
{
    // GET ?acao=admin — lista todos os imóveis (READ)
    public function listar(): void
    {
        $this->exigirPerfil('admin');

        $imovelModel = new ImovelModel($this->pdo);
        $this->render('admin_itens', ['imoveis' => $imovelModel->listar()]);
    }

    // GET ?acao=admin_form (novo) ou ?acao=admin_form&id=N (editar)
    public function formulario(): void
    {
        $this->exigirPerfil('admin');
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            // edição: os campos vêm preenchidos com os dados do banco
            $imovelModel = new ImovelModel($this->pdo);
            $imovel = $imovelModel->buscarPorId($id);
            if ($imovel === null) {
                $this->mensagem('danger', 'Imóvel não encontrado.');
                $this->redirecionar('admin');
            }
        } else {
            // cadastro: campos vazios, "disponível" já marcado
            $imovel = ['id' => null, 'nome' => '', 'categoria' => 'Casa', 'valor' => '', 'disponivel' => 1, 'descricao' => ''];
        }

        // se o salvar deu erro, mostra o que o administrador tinha digitado
        $imovel = array_merge($imovel, $this->pegarDigitado());

        $this->render('admin_form', [
            'imovel'     => $imovel,
            'categorias' => ImovelModel::CATEGORIAS,
        ]);
    }

    // POST ?acao=admin_salvar — cadastra (sem id) ou edita (com id)
    public function salvar(): void
    {
        $this->exigirPerfil('admin');
        $this->exigirPost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $dados = [
            'nome'       => trim($_POST['nome'] ?? ''),
            'categoria'  => $_POST['categoria'] ?? '',
            'valor'      => str_replace(',', '.', trim($_POST['valor'] ?? '')),
            'disponivel' => isset($_POST['disponivel']) ? 1 : 0,
            'descricao'  => trim($_POST['descricao'] ?? ''),
        ];

        $imovelModel = new ImovelModel($this->pdo);
        $erros = $imovelModel->validar($dados);

        if (!empty($erros)) {
            $this->mensagem('danger', implode(' ', $erros));
            $this->guardarDigitado($dados);
            $this->redirecionar('admin_form', $id ? ['id' => $id] : []);
        }

        if ($id) {
            if ($imovelModel->buscarPorId($id) === null) {
                $this->mensagem('danger', 'Imóvel não encontrado.');
                $this->redirecionar('admin');
            }
            $imovelModel->atualizar($id, $dados);
            $this->mensagem('success', 'Imóvel atualizado com sucesso.');
        } else {
            $imovelModel->inserir($dados);
            $this->mensagem('success', 'Imóvel cadastrado com sucesso.');
        }
        $this->redirecionar('admin');
    }

    // POST ?acao=admin_excluir — exclui um imóvel
    public function excluir(): void
    {
        $this->exigirPerfil('admin');
        $this->exigirPost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $imovelModel = new ImovelModel($this->pdo);

        if (!$id || $imovelModel->buscarPorId($id) === null) {
            $this->mensagem('danger', 'Imóvel não encontrado.');
        } elseif ($imovelModel->temVisitas($id)) {
            $this->mensagem('danger', 'Não foi possível excluir: há visitas agendadas para este imóvel. Marque-o como indisponível.');
        } else {
            $imovelModel->excluir($id);
            $this->mensagem('success', 'Imóvel excluído com sucesso.');
        }
        $this->redirecionar('admin');
    }
}
