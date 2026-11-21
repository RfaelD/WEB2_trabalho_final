<?php
// model/Model.php — classe base de todos os models.
// Guarda a conexão ($pdo) uma vez só; as filhas usam $this->pdo.

abstract class Model
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
}
