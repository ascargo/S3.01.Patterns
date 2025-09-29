<?php

class Tigger
{
    private static ?Tigger $instance = null;

    private int $roarCount = 0;

    private function __construct()
    {
        echo "Building character...<br>";
    }

    public static function getInstance(): Tigger
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function roar(): void
    {
        $this->roarCount++;
        echo "Grrr! <br>";
    }

    public function getCounter(): int
    {
        return $this->roarCount;
    }

    public function __clone()
    {
        throw new \Exception("Naughty, naughty! You cannot clone the One and Only Tigger.");
    }

    public function __wakeup()
    {
        throw new \Exception("Really?! that a dirty trick! You cannot unserialized this singleton");
    }
}
