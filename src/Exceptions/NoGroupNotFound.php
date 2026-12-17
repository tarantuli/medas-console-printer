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

class NoGroupNotFound extends FinderException
{
    public function __construct(array $groupNames)
    {
        parent::__construct($groupNames ? 'path ' . implode(', ', $groupNames) : 'no path');
    }

    public function pattern(): string
    {
        return 'Cannot find a group with %l';
    }
}
