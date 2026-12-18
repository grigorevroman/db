# DB (GR)

Простая обёртка над PDO для MySQL с базовой валидацией конфигурационного массива.

## Требования

- PHP 8.1+
- Расширение `pdo_mysql`

## Использование

Пример создания и подключения:

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use GR\DB;

$config = [
    'driver'  => 'mysql',
    'host'    => 'localhost',
    'name'    => 'test',
    'user'    => 'root',
    'pass'    => '',
];

try {
    $db = DB::create($config)
        ->connect()
        ->get();
} catch (Exception $e) {
    echo 'Ошибка: ' . $e->getMessage();
}
