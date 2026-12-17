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

use Medas\Console\{ConsolePackage, Table};
use Medas\ConsolePrinter\{ConsolePrinter, Tables\TablePrinter};
use Medas\ConsolePrinterTest\Functional\BaseTestClass;
use Medas\ServiceManager\ServiceManagerPackage;

class TablePrinterTest extends BaseTestClass
{
    public function testBasicTest(): void
    {
        ob_start();

        $table = Table::create(['id', 'package'], [
            [1, ServiceManagerPackage::class],
            [2, ConsolePackage::class],
        ]);

        service(TablePrinter::class)->print($table, service(ConsolePrinter::class));

        $output = ob_get_clean();

        self::assertStringContainsString('Medas\\ServiceManager\\ServiceManagerPackage', $output);
        self::assertStringContainsString('─', $output);
    }
}
