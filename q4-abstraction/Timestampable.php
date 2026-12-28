<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}