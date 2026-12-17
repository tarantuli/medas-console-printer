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

class GroupNotFound extends FinderException
{
    public function __construct(ConsoleCommandGroup|null $parent, string $name)
    {
        parent::__construct($name, $parent ? $parent->path() : '[root]');
    }

    public function pattern(): string
    {
        return 'Cannot find groups starting with %s in group %s';
    }
}
