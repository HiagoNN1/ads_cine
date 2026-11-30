<?php
/**
 * Classe: IngressoMeia
 * Responsável: Hiago Figueiredo (RA: 2026106090002)
 * Descrição: ingresso com desconto (50% do preço base da sessão).
 */
require_once __DIR__ . '/Ingresso.php';

class IngressoMeia extends Ingresso{
    const PERCENTUAL_MEIA = 0.5;

    public function calcularPreco(): float{
        return $this->sessao->getPrecoBase() * self::PERCENTUAL_MEIA;
    }

    public function getTipo(): string{
        return 'Meia';
    }
}