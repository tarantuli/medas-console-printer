<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinterTest\Functional\Printer;

use Medas\Console\Diff;
use Medas\ConsolePrinter\ConsolePrinter;
use Medas\ConsolePrinterTest\Functional\BaseTestClass;

class DiffPrinterTest extends BaseTestClass
{
    public function testOnlySkipsTheHeader(): void
    {
        ob_start();

        service(ConsolePrinter::class)->print(new Diff("--- Expected\n+++ Actual\n@@ @@\n--- removed SQL comment\n+added"));

        $output = ob_get_clean();

        self::assertStringNotContainsString('Expected', $output);
        self::assertStringNotContainsString('Actual', $output);
        self::assertStringContainsString('--- removed SQL comment', $output);
        self::assertStringContainsString('+added', $output);
    }
}
