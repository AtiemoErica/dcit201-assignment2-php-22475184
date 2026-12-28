<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 2

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getPhoneSummary(): string
    {
        return $this->getElectronicSummary() . ' | Storage: ' . $this->storageGb . 'GB';
    }
}