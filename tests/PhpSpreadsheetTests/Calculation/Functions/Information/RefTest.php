<?php

declare(strict_types=1);

namespace PhpOffice\PhpSpreadsheetTests\Calculation\Functions\Information;

use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;
use PHPUnit\Framework\TestCase;

final class RefTest extends TestCase
{
    public function testREF(): void
    {
        $result = ExcelError::REF();
        self::assertEquals('#REF!', $result);
    }
}
