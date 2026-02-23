<?php

class Post
{
    private static ?Post $instance = null;

    private function __construct() {}

    public static function getInstance(): Post
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function __get(string $name)
    {
        return $_POST[$name] ?? null;
    }
}