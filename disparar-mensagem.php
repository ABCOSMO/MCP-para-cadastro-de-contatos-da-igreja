<?php

use Mmc\Igreja\Domain\Model\Fiel;
use Mmc\Igreja\Infrastructure\Persistence\ConnectionCreator;
use Mmc\Igreja\Infrastructure\Repository\PdoFielRepository;

require_once 'vendor/autoload.php';

$connection = ConnectionCreator::createConnection();
$fielRepository = new PdoFielRepository($connection);

$id = null;
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];
$atendimento = $_POST['pastor'];
   
/*
$conteudo = $nome . " " . $telefone . " " . $endereco . " " . $atendimento;

file_put_contents(__DIR__ . "/meu_arquivo.txt", $conteudo);

exit();
*/

$connection->beginTransaction();
$umFiel = new Fiel(
    $id,
    $nome,
    $telefone,
    $endereco,
    $atendimento
);

$fielRepository->save($umFiel);

$connection->commit();

echo json_encode([
    'success' => true,
    'message' => 'Usuário cadastrado com sucesso!'
]);