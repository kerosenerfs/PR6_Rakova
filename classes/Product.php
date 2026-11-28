<?php
require_once __DIR__ . '/CrudOperations.php';

class Product {
    use CrudOperations;

    public function __construct(private string $name) {
        $this->create($this->name);
    }
}