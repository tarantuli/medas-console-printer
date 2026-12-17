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

use PHPUnit\Framework\TestCase;

class ConsoleReaderTest extends TestCase
{
    public function testAsksAgainAfterInvalidInput(): void
    {
        self::assertSame('Port: Port: read 443', $this->readPort("none\n443\n"));
    }

    public function testUsesTheDefaultForEmptyInput(): void
    {
        self::assertSame('Port: read 8080', $this->readPort("\n"));
    }

    private function readPort(string $input): string
    {
        $process = proc_open(
            [PHP_BINARY, __DIR__ . '/../MockUps/read-port.php'],
            [['pipe', 'r'], ['pipe', 'w']],
            $pipes
        );

        fwrite($pipes[0], $input);
        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);

        fclose($pipes[1]);
        proc_close($process);

        return $output;
    }
}
