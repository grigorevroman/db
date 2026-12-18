<?php

namespace GR;

class DB
{
    private const IN_CONF_ARR        = ' в конфигурационном массиве';
    private const REQUIRED_KEYS      = ['driver', 'host', 'name', 'user', 'pass'];
    private const ALLOWED_DRIVERS    = ['mysql'];

    private const E_ELEMENTS_MISSING = 'Отсутствуют элементы'                             . self::IN_CONF_ARR;
    private const E_KEY_MISSING      = 'Отсутствует ключ - %s'                            . self::IN_CONF_ARR;
    private const E_VAL_NOT_STR      = 'Значение элемента - %s должно быть типа - string' . self::IN_CONF_ARR;
    private const E_VAL_MISSING      = 'Отсутствует значение - %s'                        . self::IN_CONF_ARR;
    private const E_DRIVER_UNKNOWN   = 'Неизвестный драйвер - %s'                         . self::IN_CONF_ARR;
    private const E_CONNECT_FAILED   = 'Ошибка подключения к базе данных: %s';
    private const E_CONNECT_MISSING  = 'Отсутствует подключение';

    private string $driver;
    private string $host;
    private string $name;
    private string $user;
    private string $pass;
    private ?\PDO  $pdo = null;

    public function __construct(array $dbConf)
    {
            if (empty($dbConf)) {
                    throw new \Exception(self::E_ELEMENTS_MISSING);
            }
            foreach (self::REQUIRED_KEYS as $val) {
                    if (!array_key_exists($val, $dbConf)) {
                            throw new \Exception(sprintf(self::E_KEY_MISSING, $val));
                    }
                    if (!is_string($dbConf[$val])) {
                            throw new \Exception(sprintf(self::E_VAL_NOT_STR, $val));
                    }
                    if ($val === 'pass' && $dbConf[$val] === '') {
                            continue;
                    }
                    if ($dbConf[$val] === '') {
                            throw new \Exception(sprintf(self::E_VAL_MISSING, $val));
                    }
                    if ($val === 'driver' && !in_array($dbConf[$val], self::ALLOWED_DRIVERS, true)) {
                            throw new \Exception(sprintf(self::E_DRIVER_UNKNOWN, $dbConf[$val]));
                    }
            }
            $this->driver = $dbConf['driver'];
            $this->host   = $dbConf['host'];
            $this->name   = $dbConf['name'];
            $this->user   = $dbConf['user'];
            $this->pass   = $dbConf['pass'];
    }

    public static function create(array $dbConf): static
    {
            return new static($dbConf);
    }

    public function connect(): static
    {
            if (is_null($this->pdo)) {
                    $dsn = $this->driver . ':host=' . $this->host . ';dbname=' . $this->name;
                    try {
                            $this->pdo = new \PDO(
                                    $dsn,
                                    $this->user,
                                    $this->pass,
                                    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
                            );
                    } catch (\PDOException $e) {
                            throw new \Exception(sprintf(self::E_CONNECT_FAILED, $e->getMessage()));
                    }
            }
            return $this;
    }

    public function get(): \PDO
    {
            if (is_null($this->pdo)) {
                    throw new \Exception(self::E_CONNECT_MISSING);
            }
            return $this->pdo;
    }
}