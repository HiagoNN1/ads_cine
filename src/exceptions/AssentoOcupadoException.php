<?php
/**
 * Classe: AssentoOcupadoException
 * Responsável: Hiago Figueiredo (RA: 2026106090002)
 * Descrição: lançada ao tentar vender um assento que já foi vendido na sessão.
 */
require_once __DIR__ . '/CinemaException.php';

class AssentoOcupadoException extends CinemaException
{
}