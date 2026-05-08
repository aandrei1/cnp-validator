<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

require_once __DIR__ . '/../src/CnpValidator.php';

final class CnpValidatorTest extends TestCase
{
    #[DataProvider('validCnpProvider')]
    public function testValidCnpReturnsTrue(string $cnp): void
    {
        $this->assertTrue(isCnpValid($cnp));
    }

    #[DataProvider('invalidCnpProvider')]
    public function testInvalidCnpReturnsFalse(string $cnp): void
    {
        $this->assertFalse(isCnpValid($cnp));
    }

    public static function validCnpProvider(): array
    {
        return [
            'standard male 1980' => ['1800715010013'],
            'standard female 1999' => ['2991231401231'],
            'year 2004 leap day' => ['5040229469994'],
            '1800s male' => ['3500510100102'],
            'sector 52 valid' => ['9851130525006'],
        ];
    }

    public static function invalidCnpProvider(): array
    {
        return [
            'too short' => ['180071501001'],
            'too long' => ['18007150100134'],
            'invalid characters' => ['18A0715010013'],
            'invalid month' => ['1801325010013'],
            'invalid day' => ['1800732010013'],
            'invalid county' => ['1800715990013'],
            'invalid serial 000' => ['1800715000013'],
            'invalid control digit' => ['1800715010014'],
        ];
    }

}