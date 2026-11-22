<?php
// controller/VisitaController.php — solicitações do cliente (visitas).
// Todas as ações exigem perfil cliente, e o dono vem SEMPRE da sessão.

class VisitaController extends Controller
{
    // POST ?acao=visitas_agendar — cria uma visita
    public function agendar(): void
    {
        $this->exigirPerfil('cliente');
        $this->exigirPost();

        $imovelId    = filter_input(INPUT_POST, 'imovel_id', FILTER_VALIDATE_INT);
        $data        = trim($_POST['data_visita'] ?? '');
        $observacoes = trim($_POST['observacoes'] ?? '');
        $usuarioId   = $_SESSION['usuario_id']; // o dono vem da sessão, não do formulário

        if (!$imovelId) {
            $this->mensagem('danger', 'Imóvel não encontrado.');
            $this->redirecionar('catalogo');
        }

        $visitaModel = new VisitaModel($this->pdo);
        $erros = $visitaModel->validar($imovelId, $data, $observacoes);

        if (!empty($erros)) {
            $this->mensagem('danger', implode(' ', $erros));
            $this->guardarDigitado(['data_visita' => $data, 'observacoes' => $observacoes]);
            $this->redirecionar('detalhes', ['id' => $imovelId]);
        }

        $protocolo = $visitaModel->inserir($usuarioId, $imovelId, $data, $observacoes);
        $this->mensagem('success', 'Visita agendada com sucesso! Protocolo: ' . $protocolo);
        $this->redirecionar('visitas_resultado', ['protocolo' => $protocolo]);
    }

    // GET ?acao=visitas_resultado&protocolo=... — comprovante da visita
    public function resultado(): void
    {
        $this->exigirPerfil('cliente');
        $protocolo = trim($_GET['protocolo'] ?? '');

        $visitaModel = new VisitaModel($this->pdo);
        $visita = $visitaModel->buscarPorProtocolo($_SESSION['usuario_id'], $protocolo);

        if ($visita === null) {
            $this->mensagem('danger', 'Visita não encontrada.');
            $this->redirecionar('visitas');
        }
        $this->render('resultado', ['visita' => $visita]);
    }

    // GET ?acao=visitas — minhas solicitações
    public function minhas(): void
    {
        $this->exigirPerfil('cliente');

        $visitaModel = new VisitaModel($this->pdo);
        $this->render('minhas_visitas', [
            'visitas' => $visitaModel->listarDoUsuario($_SESSION['usuario_id']),
        ]);
    }

    // POST ?acao=visitas_cancelar — cancela uma visita do próprio cliente
    public function cancelar(): void
    {
        $this->exigirPerfil('cliente');
        $this->exigirPost();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $visitaModel = new VisitaModel($this->pdo);
        if ($id && $visitaModel->cancelar($_SESSION['usuario_id'], $id)) {
            $this->mensagem('success', 'Visita cancelada.');
        } else {
            $this->mensagem('danger', 'Não foi possível cancelar esta visita.');
        }
        $this->redirecionar('visitas');
    }
}
