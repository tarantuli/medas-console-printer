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

abstract class BaseTestClass extends TestCase
{
    public function execute(string $command, int|null &$exitCode = null): array
    {
        $pathToConsole = realpath(__DIR__ . '/../../bin/medas');

        exec(
            escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($pathToConsole) . ' ' . $command,
            $output,
            $exitCode
        );

        return $output;
    }
}
