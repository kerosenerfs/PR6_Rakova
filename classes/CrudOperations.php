<?php
require_once __DIR__ . '/Loggable.php';

trait CrudOperations {
    use Loggable;

    public function create(string $name): void {
        $this->log("Создан объект: $name");
    }

    public function delete(string $name): void {
        $this->log("Удалён объект: $name");
    }
}