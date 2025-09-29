<?php

class Human
{
    private $wallet;
    private $houseKeys;
    private $transport;
    private $phone;

    public function __construct($wallet, $houseKeys, $transport, $phone)
    {
        $this->wallet = $wallet;
        $this->houseKeys = $houseKeys;
        $this->transport = $transport;
        $this->phone = $phone;
    }

    public function leaveHome(): void
    {
        echo "Leaving home with: " .
        $this->wallet->name() . ", " .
        $this->houseKeys->name() . ", " .
        $this->transport->name() . ", " .
        $this->phone->name() . ".<br>";
    }
}
