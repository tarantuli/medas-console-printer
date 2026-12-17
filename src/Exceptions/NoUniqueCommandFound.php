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

use Medas\Console\Commands\{ConsoleCommand, ConsoleCommandGroup};

class NoUniqueCommandFound extends FinderException
{
    public function __construct(string $name, ConsoleCommandGroup $parent, array $matches)
    {
        $matchNames = array_map(fn(ConsoleCommand $match) => $match->name(), $matches);

        parent::__construct($name, $parent->path(), implode(', ', $matchNames));
    }

    public function pattern(): string
    {
        return 'Cannot find a unique command starting with %s in group %s, found %s';
    }
}
