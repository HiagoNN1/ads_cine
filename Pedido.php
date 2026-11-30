<?php
/**
 - - Classe: Pedido
 - - Responsável: Anna Buarque (RA 2026106090016)
 - - Descrição: Representa o pedido realizado no sistema de cinema, contendo os itens (ingressos) e o pagamento associado.
 */

class PedidoVazioException extends CinemaException {
    public function __construct(string $mensagem = "O pedido não possui nenhum item!", int $codigo = 0, ?Throwable $previous = null) {
        parent::__construct($mensagem, $codigo, $previous);
    }
}

class Pedido
{
    private int $id;
    private array $itens; 
    private ?Pagamento $pagamento; 
    private string $status;

    public function __construct(int $id, array $itens = [])
    {
        $this->id = $id;
        $this->itens = $itens;
        $this->pagamento = null;
        $this->status = "Aberto";
    }

    public function adicionarItem(Ingresso $item): void
    {
        $this->itens[] = $item;
    }
    
    public function definirPagamento(Pagamento $pagamento): void
    {
        $this->pagamento = $pagamento;
        $this->status = "Aguardando Pagamento";
    }
    
    public function calcularTotal(): float
    {
        if (empty($this->itens)) {
            throw new PedidoVazioException("Erro: Não é possível calcular o total de um pedido sem itens!");
        }

        $total = 0.0;
        foreach ($this->itens as $ingresso) {
            $total += $ingresso->calcularPreco();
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

    public function getPagamento(): ?Pagamento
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
