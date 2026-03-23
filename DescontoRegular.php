<?php
require_once '../interfaces/DescontoInterface.php';

class DescontoRegular implements DescontoInterface
{
    public function calcular($valor)
    {
        return $valor * 0.1;
    }
}