<?php

namespace Mmc\Igreja\Infrastructure\Repository;

use Mmc\Igreja\Domain\Model\Fiel;
use Mmc\Igreja\Domain\Repository\FielRepository;
use PDO;

class PdoFielRepository implements FielRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function todosFieis(): array
    {
        $sqlQuery = 'SELECT * FROM fieis;';
        $stmt = $this->connection->query($sqlQuery);

        return $this->hydrateFieisList($stmt);
    }

     private function hydrateFieisList(\PDOStatement $stmt): array
    {
        $fielDataList = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $fielList = [];

        foreach ($fielDataList as $fielData) {
            $fielList[] = new Fiel(
                $fielData['id'],
                $fielData['name'],
                $fielData['telefone'],
                $fielData['endereco'],
                $fielData['atendimento']
            );
        }

        return $fielList;
    }

    public function save(Fiel $fiel): bool
    {
        if ($fiel->id() === null) {
            return $this->insert($fiel);
        }

        return $this->update($fiel);
    }

    private function insert(Fiel $fiel): bool
    {
        $insertQuery = 'INSERT INTO fieis (nome, telefone, endereco, atendimento) 
            VALUES (:nome, :telefone, :endereco, :atendimento);';
        $stmt = $this->connection->prepare($insertQuery);

        $sucess = $stmt->execute([
            ':nome' => $fiel->nome(),
            ':telefone' => $fiel->telefone(),
            ':endereco' => $fiel->endereco(),
            ':atendimento' => $fiel->atendimento()
        ]);
        
        if($sucess) {
            $fiel->defineId($this->connection->lastInsertId());
        }        

        return $sucess;
    }

    private function update(Fiel $fiel): bool 
    {
        $updateQuery = 'UPDATE fieis
            SET nome = :nome, telefone = :telefone, endereco = :endereco, atendimento = :atendimento WHERE id = :id;';
            $stmt = $this->connection->prepare($updateQuery);
            $stmt->bindValue(':nome', $fiel->nome());
            $stmt->bindValue(':telefone', $fiel->telefone());
            $stmt->bindValue(':endereco', $fiel->endereco());
            $stmt->bindValue(':atendimento', $fiel->atendimento());
            $stmt->bindValue(':id', $fiel->id(), PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    public function remove(Fiel $fiel): bool
    {
        $stmt = $this->connection->prepare('DELETE FROM fieis WHERE id = ?;');
        $stmt->bindValue(1, $fiel->id(), PDO::PARAM_INT);
        return $stmt->execute();
    }
}