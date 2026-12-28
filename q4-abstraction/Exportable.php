<?php
declare(strict_types=1);
// Name: Erica | Student ID: 22475184 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}