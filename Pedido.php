<?php
/**
 * - Classe: Pedido
 * - Responsável: Anna Buarque (RA 2026106090016)
 * - Descrição: Representa o pedido realizado no sistema de cinema, contendo os itens (ingressos/produtos) e o pagamento associado.
 */

// Exceção customizada exigida pelo trabalho
class PedidoVazioException extends Exception {
    public function __construct(string $mensagem = "O pedido não possui nenhum item!", int $codigo = 0, ?Throwable $previous = null) {
        parent::__construct($mensagem, $codigo, $previous);
    }
}

class Pedido
{
    private int $id;
    private array $itens; 
    private ?object $pagamento; 
    private string $status;

    public function __construct(int $id, array $itens = [])
    {
        $this->id = $id;
        $this->itens = $itens;
        $this->pagamento = null;
        $this->status = "Aberto";
    }

    public function adicionarItem(object $item): void
    {
        $this->itens[] = $item;
    }
    
    public function definirPagamento(object $pagamento): void
    {
        $this->pagamento = $pagamento;
        $this->status = "Aguardando Pagamento";
    }
    
    public function calcularTotal(): float
    {
        // Lança a exceção customizada se o pedido estiver vazio
        if (empty($this->itens)) {
            throw new PedidoVazioException("Erro: Não é possível calcular o total de um pedido sem itens!");
        }

        $total = 0.0;
        foreach ($this->itens as $item) {
            if (method_exists($item, 'getPreco')) {
                $total += $item->getPreco();
            }
        }
        return $total;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function getPagamento(): ?object
    {
        return $this->pagamento;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}