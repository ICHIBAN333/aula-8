<?php
require_once '../interfaces/DescontoInterface.php';

class DescontoVIP implements DescontoInterface
{
    public function calcular($valor)
    {
        return $valor * 0.2;
    }
}