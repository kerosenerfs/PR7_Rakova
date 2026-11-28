<?php

class BaseModel {
    protected static string $table = 'base';

    public static function getTable(): string {
        return static::$table;
    }
}

class User extends BaseModel {
    protected static string $table = 'users';
}

class Order extends BaseModel {
    protected static string $table = 'orders';
}

echo User::getTable() . PHP_EOL;
echo Order::getTable() . PHP_EOL;

echo "---" . PHP_EOL;

class BaseModel2 {
    protected static string $table = 'base';

    public static function getTable(): string {
        return self::$table;
    }
}

class User2 extends BaseModel2 {
    protected static string $table = 'users';
}

class Order2 extends BaseModel2 {
    protected static string $table = 'orders';
}

echo User2::getTable() . PHP_EOL;
echo Order2::getTable() . PHP_EOL;