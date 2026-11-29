<?php

class Sessao{
    private string $data_horario_inicio;
    private float $preco_base;
    private array $assentos_vendidos = [];

    public function __construct(string $data_horario_inicio, float $preco_base){
        $this->data_horario_inicio = $data_horario_inicio;
        $this->preco_base = $preco_base;
    }

    public function getData_horario_inicio(): string{ 
        return $this->data_horario_inicio;
    }
    public function getPreco_base(): float{
        return $this->preco_base;
    }

    
}

?>