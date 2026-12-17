<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter;

use Medas\Console\ConsolePackage;
use Medas\Core\{AsSingleton, BasePackage};

class ConsolePrinterPackage extends BasePackage
{
    use AsSingleton;

    public function dependencies(): array
    {
        return [
            ConsolePackage::instance(),
        ];
    }

    public function postInstall(): void
    {
        new BinFileChecker()->check();
    }

    public function sourceDirectory(): string
    {
        return __DIR__;
    }
}
