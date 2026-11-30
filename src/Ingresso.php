<?php
/**
 * Classe: Ingresso
 * Responsável: Hiago Figueiredo (RA: 2026106090002)
 * Descrição: classe abstrata (contrato comum) de todos os ingressos do cinema.
 *            Criar um ingresso equivale a vender o assento na sessão.
 */

abstract class Ingresso{
    const STATUS_ATIVO = 'ativo';
    const STATUS_REEMBOLSO = 'reembolsado';

    private static int $totalEmitidos =0;

    protected Sessao $sessao;
    protected Assento $assento;
    private string $codigoQr;
    private string $status;

   /**
    * @throws AssentoOcupadoException se o assento já foi vendido nessa sessão
    * @throws SessaoLotadaException   se a sessão estiver lotada
    */
   public function __construct(Sessao $sessao, Assento $assento){
    $sessao->venderAssento($assento);
    $this->sessao = $sessao;
    $this->assento = $assento;
    $this->codigoQr = strtoupper(substr(md5(uniqid('', true)), 0, 10));
    $this->status = self::STATUS_ATIVO;
    self::$totalEmitidos++;
   }
   abstract public function calcularPreco(): float;
   abstract public function getTipo(): string;

   public function reembolsar(): void{
    if ($this->status === self::STATUS_ATIVO){
        $this->status = self::STATUS_REEMBOLSO;
        $this->sessao->liberarAssento($this->assento);

    }
   }
   public function getSessao(): Sessao{
    return $this->sessao;
   }
   public function getAssento(): Assento{
    return $this->assento;
   }
   public function getCodigoQr(): string{
    return $this->codigoQr;
   }
   public function getStatus(): string{
    return $this->status;
   }
   public static function getTotalEmitidos(): int{
    return self::$totalEmitidos;
   }
}