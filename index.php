<?php
require_once 'interfaces/DatabaseInterface.php';
require_once 'interfaces/NotificadorInterface.php';
require_once 'interfaces/DescontoInterface.php';

require_once 'services/MySQL.php';
require_once 'services/Email.php';

require_once 'descontos/DescontoVIP.php';
require_once 'descontos/DescontoRegular.php';

require_once 'models/Pedido.php';

$db = new MySQL();
$email = new Email();
$desconto = new DescontoVIP(); // ou Regular

$pedido = new Pedido(100, $db, $email, $desconto);
$pedido->processarPedido();