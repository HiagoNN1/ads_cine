<?php
/**
 * Classe: Sessao
 * Responsável: Hiago Figueiredo (RA: 2026106090002)
 * Descrição: exibição de um Filme em uma Sala num horário; controla os
 *            assentos vendidos e lança exceção se ocupado ou lotada.
 */
require_once __DIR__ . '/exceptions/CinemaException.php';
require_once __DIR__ . '/exceptions/AssentoOcupadoException.php';
require_once __DIR__ . '/exceptions/SessaoLotadaException.php';

class Sessao{
    private string $data_horario_inicio;
    private float $preco_base;
    private array $assentos_vendidos = [];
    private Filme $filme;
    private Sala $sala;

    public function __construct(string $data_horario_inicio, float $preco_base, Filme $filme, Sala $sala){
        $this->data_horario_inicio = $data_horario_inicio;
        $this->preco_base = $preco_base;
        $this->filme = $filme;
        $this->sala = $sala;
    }

    public function getData_horario_inicio(): string{ 
        return $this->data_horario_inicio;
    }
    public function getPreco_base(): float{
        return $this->preco_base;
    }
    public function getFilme(): Filme{
        return $this->filme;
    }
    public function getSala(): Sala{
        return $this->sala;
    }
    public function getTotalVendidos(): int{
        return count($this->assentos_vendidos);
    }
   public function estaLotada (): bool{
       return $this->getTotalVendidos() >= $this->sala->getCapacidade();
     }
    public function assentoOcupado(Assento $assento): bool{
        foreach($this->assentos_vendidos as $vendido){
            if($vendido == $assento){
                return true;
            }
        }
        return false;
      }
      /**
     * @throws AssentoOcupadoException se o assento já foi vendido nesta sessão
     * @throws SessaoLotadaException   se não houver mais assentos livres
     */
      public function venderAssento(Assento $assento): void{
            if ($this-> assentoOcupado($assento)){
                throw new AssentoOcupadoException("Assento já está ocupado nessa sessão");
            }
            if( $this-> estaLotada()){
                throw new SessaoLotadaException("Esta sessão está lotada");
            }
            $this->assentos_vendidos[] = $assento;
        }
        public function liberarAssento(Assento $assento): void{
            foreach($this->assentos_vendidos as $indice => $vendido){
                if($vendido == $assento){
                    unset($this->assentos_vendidos[$indice]);
                    $this->assentos_vendidos = array_values($this->assentos_vendidos);
                    return;
                }
            }
        }


    }


    

