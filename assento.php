<?php

class Assento {
    private $fileira;
    private $numero;
    private $tipo;

    public function __construct($fileira, $numero, $tipo) {
        $this->fileira = $fileira;
        $this->numero = $numero;
        $this->tipo = $tipo;
    }

    public function getFileira() {
        return $this->fileira;
    }

    public function getNumero() {
        return $this->numero;
    }

    public function getTipo() {
        return $this->tipo;
    }
}

$rodrigo = new Assento("A", 1, "VIP");
$marcela = new Assento("B", 2, "Regular");
$henrique = new Assento("C", 3, "Regular");
echo "Assento: Fileira {$rodrigo->getFileira()}, Número {$rodrigo->getNumero()}, Tipo {$rodrigo->getTipo()}". "<br>";
echo "Assento: Fileira {$marcela->getFileira()}, Número {$marcela->getNumero()}, Tipo {$marcela->getTipo()}". "<br>";
echo "Assento: Fileira {$henrique->getFileira()}, Número {$henrique->getNumero()}, Tipo {$henrique->getTipo()}". "<br>";