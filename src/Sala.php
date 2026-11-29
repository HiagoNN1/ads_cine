<?php

/**
 * - Classe: Sala
 * - Responsável: Emanuela Alencar (RA 2026106090022)
 * - Descrição: Representa uma sala de cinema, gerenciando sua identificação, capacidade, configuração de exibição 3D e organização dos assentos.
 */

class Sala
{
    // Atributos
    private int $numeroDaSala;
    private int $capacidade;
    private array $assentos = [];

    private bool $possui3D;

    // Construtor
    public function __construct(
        int $numeroDaSala,
        int $capacidade,
        bool $possui3D = false
    ) {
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

    public function setNumeroDaSala(int $numeroDaSala): void
    {
        if ($numeroDaSala <= 0) {
            throw new InvalidArgumentException(
                "O número da sala deve ser maior que zero."
            );
        }

        $this->numeroDaSala = $numeroDaSala;
    }

    public function setCapacidade(int $capacidade): void
    {
        if ($capacidade <= 0) {
            throw new InvalidArgumentException(
                "A capacidade deve ser maior que zero."
            );
        }

        if ($capacidade < count($this->assentos)) {
            throw new InvalidArgumentException(
                "A capacidade não pode ser inferior à quantidade de assentos cadastrados."
            );
        }

        $this->capacidade = $capacidade;
    }

    public function setPossui3D(bool $possui3D): void
    {
        $this->possui3D = $possui3D;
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
