<?php
/**
 * Classe: IngressoInteira
 * Responsável: Hiago Figueiredo (RA: 2026106090002)
 * Descrição: ingresso de preço cheio (100% do preço base da sessão).
 */
require_once __DIR__ . '/Ingresso.php';

class IngressoInteira extends Ingresso{
    public function calcularPreco(): float{
        return $this->sessao->getPrecoBase();
    }

    public function getTipo(): string{
        return 'Inteira';
    }
}