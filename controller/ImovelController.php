<?php
// controller/ImovelController.php — telas públicas: catálogo e detalhes.

class ImovelController extends Controller
{
    // GET ?acao=catalogo (página inicial)
    public function catalogo(): void
    {
        // categoria da URL; se não tiver, usa o cookie da última escolha
        $categoria = $_GET['categoria'] ?? ($_COOKIE['ultima_categoria'] ?? 'Todos');

        // só aceita valores da lista
        if (!in_array($categoria, ImovelModel::CATEGORIAS, true)) {
            $categoria = 'Todos';
        }

        // lembra a escolha por 30 dias (preferência, não é dado de segurança)
        setcookie('ultima_categoria', $categoria, time() + 60 * 60 * 24 * 30, '/');

        $imovelModel = new ImovelModel($this->pdo);
        $this->render('catalogo', [
            'imoveis'    => $imovelModel->listar($categoria),
            'categoria'  => $categoria,
            'categorias' => ImovelModel::CATEGORIAS,
        ]);
    }

    // GET ?acao=detalhes&id=N
    public function detalhes(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $imovelModel = new ImovelModel($this->pdo);
        $imovel = $id ? $imovelModel->buscarPorId($id) : null;

        if ($imovel === null) {
            $this->mensagem('danger', 'Imóvel não encontrado.');
            $this->redirecionar('catalogo');
        }

        // se o agendamento deu erro, o formulário volta com o que foi digitado
        $digitado = $this->pegarDigitado();

        $this->render('detalhes', [
            'imovel'      => $imovel,
            'hoje'        => date('Y-m-d'),
            'data_visita' => $digitado['data_visita'] ?? '',
            'observacoes' => $digitado['observacoes'] ?? '',
        ]);
    }
}
