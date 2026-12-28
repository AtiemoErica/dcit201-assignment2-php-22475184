<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 2

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getFoodSummary(): string
    {
        return $this->getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}