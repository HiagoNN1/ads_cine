<?php

class Sala
{
    private int $numeroDaSala;
    private int $capacidade;
    private array $assentos = [];
    private bool $possui3D;

    public function __construct(int $numeroDaSala, int $capacidade, bool $possui3D = false) {
        $this->setNumeroDaSala($numeroDaSala);
        $this->setCapacidade($capacidade);
        $this->setPossui3D($possui3D);
    }

    public function getNumeroDaSala(): int
    {
        return $this->numeroDaSala;
    }

    public function getCapacidade(): int
    {
        return $this->capacidade;
    }

    public function getPossui3D(): bool
    {
        return $this->possui3D;
    }

    public function getAssentos(): array
    {
        return $this->assentos;
    }

    public function adicionarAssento(Assento $assento): bool
    {
        if (count($this->assentos) >= $this->capacidade) {
            return false;
        }

        if ($this->possuiAssento($assento)) {
            return false;
        }

        $this->assentos[] = $assento;

        return true;
    }

    public function removerAssento(Assento $assento): bool
    {
        $indice = array_search(
            $assento,
            $this->assentos,
            true
        );

        if ($indice === false) {
            return false;
        }

        array_splice($this->assentos, $indice, 1);

        return true;
    }

    public function possuiAssento(Assento $assento): bool
    {
        return in_array($assento, $this->assentos, true);
    }

    public function getQuantidadeAssentos(): int
    {
        return count($this->assentos);
    }

}

?>