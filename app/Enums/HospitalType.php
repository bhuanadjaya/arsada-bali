<?php

namespace App\Enums;

enum HospitalType: string
{
    case Rsud = 'RSUD';
    case Rsu = 'RSU';
    case Rsj = 'RSJ';
    case RsMata = 'RS Mata';
    case RsPratama = 'RS Pratama';

    public function label(): string
    {
        return $this->value;
    }
}
