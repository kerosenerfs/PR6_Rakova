<?php
require_once 'classes/Rectangle.php';
require_once 'classes/Circle.php';

$shapes = [
    new Rectangle(4, 6),
    new Circle(5),
    new Rectangle(2, 3)
];

foreach ($shapes as $shape) {
    echo get_class($shape) . ": площадь = " . round($shape->area(), 2)
        . ", периметр = " . round($shape->perimeter(), 2) . "\n";
}