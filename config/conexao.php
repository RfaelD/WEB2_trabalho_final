<?php
// config/conexao.php cria o $pdo usado pelos models.


$host       = 'localhost';
$porta      = '3306';
$banco      = 'quadrivago';
$usuario_bd = 'root';
$senha_bd   = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4", $usuario_bd, $senha_bd);
    // erros do banco viram exceção (PDOException)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Erro na conexão com o banco de dados. Confira o arquivo config/conexao.php.');
}
