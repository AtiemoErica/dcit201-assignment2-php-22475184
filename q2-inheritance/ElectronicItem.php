<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 2

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getElectronicSummary(): string
    {
        return $this->getSummary() . ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}