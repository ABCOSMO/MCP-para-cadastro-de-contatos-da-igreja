<?php

namespace Mmc\Igreja\Domain\Model;

class Fiel
{
    private ?int $id;
    private string $nome;
    private $telefone;
    private $endereco;
    private $atendimento;

    public function __construct(
        ?int $id, 
        string $nome,
        string $telefone, 
        string $endereco, 
        string $atendimento,
        )
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->telefone = $telefone;
        $this->endereco = $endereco;
        $this->atendimento = $atendimento;
    }

    public function defineId(int $id): void
    {
        if (!is_null($this->id)) {
            throw new \DomainException('Você só pode definir o ID uma vez.');
        }

        $this->id = $id;
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function nome(): string
    {
        return $this->nome;
    }

    public function telefone(): string
    {
        return $this->telefone;
    }

    public function endereco(): string
    {
        return $this->endereco;
    }

    public function atendimento(): string
    {
        return $this->atendimento;
    }

}
