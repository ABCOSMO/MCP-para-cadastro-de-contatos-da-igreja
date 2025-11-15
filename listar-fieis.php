<?php
use Mmc\Igreja\Domain\Model\Fiel;
use Mmc\Igreja\Infrastructure\Persistence\ConnectionCreator;

require_once 'vendor/autoload.php';

$pdo = ConnectionCreator::createConnection();

$statement = $pdo->query('SELECT * FROM fieis;');

$fieisDataList = $statement->fetchAll(PDO::FETCH_ASSOC);
$fieisList = [];

foreach ($fieisDataList as $fielNewData) {
    $fieisList[] = new Fiel(
        $fielNewData['id'],
        $fielNewData['nome'],
        $fielNewData['telefone'],
        $fielNewData['endereco'],
        $fielNewData['atendimento']
    );
}

var_dump($fieisList);