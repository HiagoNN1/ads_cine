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
    private string $dataHorarioInicio;
    private float $precoBase;
    private array $assentosVendidos = [];
    private Filme $filme;
    private Sala $sala;

    public function __construct(string $dataHorarioInicio, float $precoBase, Filme $filme, Sala $sala){
        $this->dataHorarioInicio = $dataHorarioInicio;
        $this->precoBase = $precoBase;
        $this->filme = $filme;
        $this->sala = $sala;
    }

    public function getDataHorarioInicio(): string{ 
        return $this->dataHorarioInicio;
    }
    public function getPrecoBase(): float{
        return $this->precoBase;
    }
    public function getFilme(): Filme{
        return $this->filme;
    }
    public function getSala(): Sala{
        return $this->sala;
    }
    public function getTotalVendidos(): int{
        return count($this->assentosVendidos);
    }
   public function estaLotada (): bool{
       return $this->getTotalVendidos() >= $this->sala->getCapacidade();
     }
    public function assentoOcupado(Assento $assento): bool{
        foreach($this->assentosVendidos as $vendido){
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
            $this->assentosVendidos[] = $assento;
        }
        public function liberarAssento(Assento $assento): void{
            foreach($this->assentosVendidos as $indice => $vendido){
                if($vendido == $assento){
                    unset($this->assentosVendidos[$indice]);
                    $this->assentosVendidos = array_values($this->assentosVendidos);
                    return;
                }
            }
        }


    }


    

