<?php
/**
 * Classe: SessaoLotadaException
 * Responsável: Hiago Figueiredo (RA: 2026106090002)
 * Descrição: lançada ao tentar vender um ingresso em uma sessão sem assentos livres.
 */
require_once __DIR__ . '/CinemaException.php';

class SessaoLotadaException extends CinemaException
{
}