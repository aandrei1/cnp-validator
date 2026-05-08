<?php

declare(strict_types=1);

const VALID_COUNTY_CODES = [
    '01', '02', '03', '04', '05', '06', '07', '08', '09',
    '10', '11', '12', '13', '14', '15', '16', '17', '18', '19',
    '20', '21', '22', '23', '24', '25', '26', '27', '28', '29',
    '30', '31', '32', '33', '34', '35', '36', '37', '38', '39',
    '40', '41', '42', '43', '44', '45', '46',
    '51', '52',
];

const CONTROL_KEY = '279146358279';

const BRACKET_1 = [1, 2, 7, 8, 9];
const BRACKET_2 = [3, 4];

function isCnpValid(string $value): bool
{
    // validare 13 cifre
    if (!preg_match('/^\d{13}$/', $value)) {
        return false;
    }

    $firstDigit = (int) $value[0];

    // validare prima cifra intre 1 si 9
    if ($firstDigit < 1 || $firstDigit > 9) {
        return false;
    }

    $yearPart = (int) substr($value, 1, 2);
    $month = (int) substr($value, 3, 2);
    $day = (int) substr($value, 5, 2);
    $countyCode = substr($value, 7, 2);
    $serialNumber = (int) substr($value, 9, 3);
    $controlDigit = (int) $value[12];

    // construim anul
    if (in_array($firstDigit, BRACKET_1, true)) {
        $year = 1900 + $yearPart;
    } elseif (in_array($firstDigit, BRACKET_2, true)) {
        $year = 1800 + $yearPart;
    } else {
        $year = 2000 + $yearPart;
    }

    // validare data nastere
    if (!checkdate($month, $day, $year)) {
        return false;
    }

    // validare cod judet/sector
    if (!in_array($countyCode, VALID_COUNTY_CODES, true)) {
        return false;
    }

    // NNN trebuie sa fie intre 001 si 999
    if ($serialNumber < 1 || $serialNumber > 999) {
        return false;
    }

    // calcul cifra de control
    $sum = 0;

    for ($i = 0; $i < 12; $i++) {
        $sum += (int) $value[$i] * (int) CONTROL_KEY[$i];
    }

    $remainder = $sum % 11;
    $expectedControlDigit = $remainder === 10 ? 1 : $remainder;

    return $controlDigit === $expectedControlDigit;
}