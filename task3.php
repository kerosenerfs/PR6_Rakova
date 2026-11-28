<?php
require_once 'classes/Order.php';
require_once 'classes/User.php';

$order = new Order("Ноутбук");
$order->log("Заказ оплачен");
echo "Заказ создан: " . $order->getCreatedAt() . "\n";
echo "Логи заказа:\n";
$order->printLogs();

echo "\n";

$user = new User("Мария");
$user->log("Вход в систему");
echo "Логи пользователя:\n";
$user->printLogs();