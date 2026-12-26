<?php

declare(strict_types=1);

namespace PhpOffice\PhpSpreadsheetTests\Calculation\Functions\Logical;

final class FalseTest extends AllSetupTeardown
{
    public function testFALSE(): void
    {
        $this->runTestCase('FALSE', false);
    }
}
