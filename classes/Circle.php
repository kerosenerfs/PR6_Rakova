<?php
require_once __DIR__ . '/Shape.php';

class Circle implements Shape {
    public function __construct(
        private float $radius
    ) {}

    public function area(): float {
        return pi() * $this->radius ** 2;
    }

    public function perimeter(): float {
        return 2 * pi() * $this->radius;
    }
}