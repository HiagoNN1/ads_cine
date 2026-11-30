<?php
/**
 * Classe: Pagamento
 * Responsável: Maria Souza (RA 2026106090024)
 * Descrição: Esta classe representa um pagamento e contém métodos para processar o pagamento, 
 * verificar o status e gerar recibos.
 */
abstract class Pagamento {
    protected $valor;
    protected $status;

    public function __construct($valor) {
        $this->valor = $valor;
        $this->status = 'pendente';
    }

    abstract public function processarPagamento();

    public function verificarStatus() {
        return $this->status;
    }

    public function gerarRecibo() {
        if ($this->status === 'aprovado') {
            return "Recibo: Pagamento de R$ {$this->valor} aprovado.";
        } else {
            return "Recibo: Pagamento de R$ {$this->valor} não aprovado.";
        }
    }
}