<?php

class MathHelper {
    public static float $pi = 3.14159;

    public static function add(float $a, float $b): float {
        return $a + $b;
    }

    public static function subtract(float $a, float $b): float {
        return $a - $b;
    }

    public static function multiply(float $a, float $b): float {
        return $a * $b;
    }

    public static function divide(float $a, float $b): float {
        if ($b == 0) {
            throw new DivisionByZeroError("Деление на ноль");
        }
        return $a / $b;
    }

    public static function circleArea(float $r): float {
        return self::$pi * $r * $r;
    }
}

echo MathHelper::add(10, 5) . PHP_EOL;
echo MathHelper::subtract(10, 5) . PHP_EOL;
echo MathHelper::multiply(10, 5) . PHP_EOL;

try {
    echo MathHelper::divide(10, 0) . PHP_EOL;
} catch (DivisionByZeroError $e) {
    echo "Ошибка: " . $e->getMessage() . PHP_EOL;
}

echo MathHelper::divide(10, 2) . PHP_EOL;
echo MathHelper::circleArea(2) . PHP_EOL;