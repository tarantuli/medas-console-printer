<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\ConfigOptions;

use Medas\Core\{Attributes\Service, Interfaces\ConfigGroup, Interfaces\ConfigOption};

/**
 * Config option `console.table-left-indent`: how many spaces there are to the left of a table.
 */
#[Service]
readonly class TableLeftIndent implements ConfigOption
{
    public function __construct(
        private ConsolePrinterConfigGroup $group,
    )
    {
    }

    public function group(): ConfigGroup
    {
        return $this->group;
    }

    public function name(): string
    {
        return 'table-left-indent';
    }

    public function description(): string
    {
        return 'Number of spaces to indent table rows from the left';
    }

    public function hasDefault(): bool
    {
        return true;
    }

    public function default(): int
    {
        return 3;
    }
}
