<?php

use Mmc\Igreja\Infrastructure\Persistence\ConnectionCreator;

require_once 'vendor/autoload.php';

$connection = ConnectionCreator::createConnection();

echo 'Conectei';

$connection->exec('CREATE TABLE fieis (
    id INTEGER PRIMARY KEY,
    nome TEXT,
    telefone TEXT,
    endereco TEXT,
    atendimento TEXT
);');