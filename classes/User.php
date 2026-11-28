<?php
require_once __DIR__ . '/Loggable.php';

class User {
    use Loggable;

    public function __construct(private string $name) {
        $this->log("Пользователь {$this->name} зарегистрирован");
    }
}