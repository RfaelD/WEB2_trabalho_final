<?php
// model/VisitaModel.php — SQL e regras da tabela visitas (as solicitações).
// O id do usuário sempre chega por parâmetro, vindo do controller.

class VisitaModel extends Model
{
    // Regras do agendamento. Devolve a lista de erros (vazia = pode agendar).
    public function validar(int $imovelId, string $data, string $observacoes): array
    {
        $erros = [];

        // o imóvel precisa existir e estar disponível (conferido no banco)
        $stmt = $this->pdo->prepare("SELECT id FROM imoveis WHERE id = :id AND disponivel = 1");
        $stmt->execute(['id' => $imovelId]);
        if ($stmt->fetch() === false) {
            $erros[] = 'Este imóvel não está disponível.';
        }

        // a data precisa ser válida (AAAA-MM-DD) e não pode ser antes de hoje
        $d = DateTime::createFromFormat('Y-m-d', $data);
        if (!$d || $d->format('Y-m-d') !== $data) {
            $erros[] = 'Informe uma data válida.';
        } elseif ($data < date('Y-m-d')) {
            $erros[] = 'A data da visita não pode ser anterior a hoje.';
        }

        if (mb_strlen($observacoes) > 500) {
            $erros[] = 'As observações devem ter no máximo 500 caracteres.';
        }
        return $erros;
    }

    // Grava a visita e devolve o protocolo gerado.
    public function inserir(int $usuarioId, int $imovelId, string $data, string $observacoes): string
    {
        $protocolo = 'QUAD_' . strtoupper(bin2hex(random_bytes(5)));

        $stmt = $this->pdo->prepare(
            "INSERT INTO visitas (usuario_id, imovel_id, data_visita, observacoes, protocolo, status)
             VALUES (:usuario_id, :imovel_id, :data_visita, :observacoes, :protocolo, 'pendente')"
        );
        $stmt->execute([
            'usuario_id'  => $usuarioId,
            'imovel_id'   => $imovelId,
            'data_visita' => $data,
            'observacoes' => $observacoes,
            'protocolo'   => $protocolo,
        ]);
        return $protocolo;
    }

    // Só as visitas do usuário informado (WHERE v.usuario_id).
    public function listarDoUsuario(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT v.id, v.protocolo, v.status, v.observacoes,
                    DATE_FORMAT(v.data_visita, '%d/%m/%Y') AS data_br,
                    i.id AS imovel_id, i.nome AS imovel_nome, i.valor
               FROM visitas v
               JOIN imoveis i ON i.id = v.imovel_id
              WHERE v.usuario_id = :usuario_id
              ORDER BY v.criado_em DESC, v.id DESC"
        );
        $stmt->execute(['usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    // Comprovante: busca pelo protocolo, mas só se a visita for do usuário.
    public function buscarPorProtocolo(int $usuarioId, string $protocolo): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT v.protocolo, v.status, v.observacoes,
                    DATE_FORMAT(v.data_visita, '%d/%m/%Y') AS data_br,
                    i.id AS imovel_id, i.nome AS imovel_nome, i.valor
               FROM visitas v
               JOIN imoveis i ON i.id = v.imovel_id
              WHERE v.protocolo = :protocolo AND v.usuario_id = :usuario_id"
        );
        $stmt->execute(['protocolo' => $protocolo, 'usuario_id' => $usuarioId]);
        $visita = $stmt->fetch();
        return $visita ?: null;
    }

    // Cancela só se a visita for do usuário e ainda estiver pendente.
    // Devolve true se cancelou.
    public function cancelar(int $usuarioId, int $visitaId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE visitas SET status = 'cancelada'
              WHERE id = :id AND usuario_id = :usuario_id AND status = 'pendente'"
        );
        $stmt->execute(['id' => $visitaId, 'usuario_id' => $usuarioId]);
        return $stmt->rowCount() === 1;
    }
}
