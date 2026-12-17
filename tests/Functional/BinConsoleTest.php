<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinterTest\Functional;

class BinConsoleTest extends BaseTestClass
{
    public function testExecuteConsole(): void
    {
        $output = $this->execute('console:command-list', $exitCode);

        self::assertStringContainsString('Available', implode("\n", $output));
        self::assertSame(0, $exitCode);
    }

    public function testAnUnknownCommandFails(): void
    {
        foreach (['unknown', 'unknown:command', 'console:unknown'] as $command) {
            $output = $this->execute($command, $exitCode);

            self::assertStringContainsString(
                "Could not execute command \"$command\"",
                implode("\n", $output)
            );

            self::assertSame(1, $exitCode);
        }
    }
}
