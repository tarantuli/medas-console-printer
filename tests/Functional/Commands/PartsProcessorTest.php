<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinterTest\Functional\Commands;

use Medas\ConsolePrinter\Commands\ArgumentParser\PartsProcessor;
use Medas\ConsolePrinter\Exceptions\MultipleShortCodesWithValueGiven;
use PHPUnit\Framework\TestCase;

class PartsProcessorTest extends TestCase
{
    public function testSplitsArgumentsAndOptions(): void
    {
        $parts = ['first', '--format=csv', '--verbose', '-f=pdf', '-q', '--', '-last'];

        self::assertSame(
            [['first', '-last'], ['format' => 'csv', 'verbose' => true, 'f' => 'pdf', 'q' => true]],
            new PartsProcessor()->process($parts)
        );
    }

    public function testGroupedShortCodesAreSeparateFlags(): void
    {
        self::assertSame([[], ['a' => true, 'b' => true]], new PartsProcessor()->process(['-ab']));
    }

    public function testGroupedShortCodesCannotHaveAValue(): void
    {
        $this->expectException(MultipleShortCodesWithValueGiven::class);

        new PartsProcessor()->process(['-ab=csv']);
    }
}
