<?php
require_once __DIR__ . '/Loggable.php';
require_once __DIR__ . '/Timestampable.php';

class Order {
    use Loggable, Timestampable;

    public function __construct(private string $item) {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$this->item}");
    }
}