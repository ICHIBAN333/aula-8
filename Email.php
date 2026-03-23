<?php
require_once '../interfaces/NotificadorInterface.php';

class Email implements NotificadorInterface
{
    public function enviar($mensagem)
    {
        echo "Enviando email: {$mensagem} <br>";
    }
}