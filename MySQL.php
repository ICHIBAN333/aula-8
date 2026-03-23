<?php
require_once '../interfaces/DatabaseInterface.php';

class MySQL implements DatabaseInterface
{
    public function salvarPedido($valor)
    {
        echo "Salvando pedido no MySQL com valor {$valor} <br>";
    }
}