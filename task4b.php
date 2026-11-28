<?php
require_once 'classes/Product.php';

$product = new Product("Смартфон");
$product->delete("Смартфон");
echo "Логи продукта:\n";
$product->printLogs();