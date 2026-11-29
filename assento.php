<?php
/**
 * Autoria
 * Nome: Diego 
 * RA: [2026106090024]
 * Classe: Assento
 */

class Assento {
    private $fileira;
    private $numero;
    private $tipo;

    public function __construct($fileira, $numero, $tipo) {
        $this->setFileira($fileira);
        $this->setNumero($numero);
        $this->setTipo($tipo);
    }

    public function setFileira($fileira) {
        if (!preg_match('/^[A-Z]$/', $fileira)) {
            throw new InvalidArgumentException("Fileira deve ser uma letra de A a Z.");
        }
        $this->fileira = $fileira;
    }

    public function setNumero($numero) {
        if (!is_int($numero) || $numero <= 0) {
            throw new InvalidArgumentException("Número do assento deve ser um inteiro positivo.");
        }
        $this->numero = $numero;
    }

    public function setTipo($tipo) {
        $validos = ["Regular", "VIP"];
        if (!in_array($tipo, $validos, true)) {
            throw new InvalidArgumentException("Tipo deve ser: " . implode(" ou ", $validos));
        }
        $this->tipo = $tipo;
    }

    public function getFileira() { return $this->fileira; }
    public function getNumero()  { return $this->numero; }
    public function getTipo()    { return $this->tipo; }

    public function __toString() {
        return "{$this->fileira}{$this->numero} ({$this->tipo})";
    }
}