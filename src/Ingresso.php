<?php

abstract class Ingresso{
    const STATUS_ATIVO = 'ativo';
    const STATUS_REEMBOLSO = 'reembolsado';

    private static int $total_emitidos =0;

    protected Sessao $sessao;
    protected Assento $assento;
    private string $codigo_qr;
    private string $status;

   /**
    * @throws AssentoOcupadoException se o assento já foi vendido nessa sessão
    * @throws SessaoLotadaException   se a sessão estiver lotada
    */
   public function __construct(Sessao $sessao, Assento $assento){
    $sessao->venderAssento($assento);
    $this->sessao = $sessao;
    $this->assento = $assento;
    $this->codigo_qr = strtoupper(substr(md5(uniqid('', true)), 0, 10));
    $this->status = self::STATUS_ATIVO;
    self::$total_emitidos++;
   }
   abstract public function calcularPreco(): float;
   abstract public function getTipo(): string;


}