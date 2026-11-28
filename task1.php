<?php

class Product {
    public static int $total = 0;

    public function __construct() {
        self::$total++;
    }

    public static function getTotal(): int {
        return self::$total;
    }
}

echo "До создания объектов: " . Product::getTotal() . PHP_EOL;

$p1 = new Product();
$p2 = new Product();
$p3 = new Product();
$p4 = new Product();
$p5 = new Product();

echo "После создания 5 объектов: " . Product::getTotal() . PHP_EOL;

unset($p1);

echo "После unset одного объекта: " . Product::getTotal() . PHP_EOL;

// Значение не изменилось, потому что unset удаляет переменную-ссылку на объект, 
// но не вызывает деструктор, который уменьшил бы счётчик. 
// Статическое свойство total увеличивается только в конструкторе и никогда не уменьшается.