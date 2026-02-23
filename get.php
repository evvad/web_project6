<?php

class Get
{
    private static ?Get $instance = null;

    private function __construct() {}

    public static function getInstance(): Get
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function __get(string $name)
    {
        return $_GET[$name] ?? null;
    }
}