<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Exceptions;

use Medas\Console\Commands\ConsoleCommandGroup;

class CommandNotFound extends FinderException
{
    public function __construct(string $name, ConsoleCommandGroup $parent)
    {
        parent::__construct($name, $parent->path());
    }

    public function pattern(): string
    {
        return 'Cannot find commands starting with %s in group %s';
    }
}
