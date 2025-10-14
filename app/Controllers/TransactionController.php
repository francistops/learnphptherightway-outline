<?php

declare(strict_types=1);

namespace App\Controllers;

class TransactionController
{
    public function __construct(
        private float $amount,
        private string $description
    ) {
    }

    public function addTax(float $rate): TransactionController
    {
        $this->amount += $this->amount * $rate / 100;
        return $this;
    }

    public function applyDiscount(float $rate): TransactionController
    {
        $this->amount -= $this->amount * $rate / 100;
        return $this;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function __destruct()
    {
        echo 'destruct ' . $this->description . '<br>';
    }
}
