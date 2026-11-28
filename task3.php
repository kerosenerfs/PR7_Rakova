<?php

class Config {
    private static array $settings = [];

    public static function set(string $key, mixed $value): void {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed {
        return self::$settings[$key] ?? $default;
    }

    public static function all(): array {
        return self::$settings;
    }

    public static function remove(string $key): void {
        unset(self::$settings[$key]);
    }
}

Config::set('app_name', 'MyApp');
Config::set('debug', true);
Config::set('version', '1.0');
Config::set('lang', 'ru');

echo Config::get('app_name') . PHP_EOL;
echo Config::get('nonexistent', 'default_value') . PHP_EOL;

print_r(Config::all());

Config::remove('lang');
print_r(Config::all());