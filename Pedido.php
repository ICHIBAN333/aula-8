<?php
class Pedido
{
    private $valor;
    private $db;
    private $notificador;
    private $desconto;

    public function __construct($valor, $db, $notificador, $desconto)
    {
        $this->valor = $valor;
        $this->db = $db;
        $this->notificador = $notificador;
        $this->desconto = $desconto;
    }

    public function processarPedido()
    {
        $valorFinal = $this->valor - $this->desconto->calcular($this->valor);

        $this->db->salvarPedido($valorFinal);
        $this->notificador->enviar("Pedido no valor de {$valorFinal} processado");
    }
}