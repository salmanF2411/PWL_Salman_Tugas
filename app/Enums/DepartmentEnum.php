<?php

namespace App\Enums;

enum DepartmentEnum: string
{
    case SIPIL = '1';
    case INDUSTRI = '2';
    case INFORMATIKA = '3';
    case ELEKTRO = '4';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::SIPIL => 'TEKNIK SIPIL',
            self::INDUSTRI => 'TEKNIK INDUSTRI',
            self::INFORMATIKA => 'TEKNIK INFORMATIKA',
            self::ELEKTRO => 'TEKNIK ELEKTRO'
        };
    }

    public function getCode(): ?string
    {
        return match ($this) {
            self::SIPIL => '22201',
            self::INDUSTRI => '26201',
            self::INFORMATIKA => '55201',
            self::ELEKTRO => '33201'
        };
    }
}
