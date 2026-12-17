<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Tables\TablePrinter;

use Medas\Console\Table;
use Medas\ConsolePrinter\{ConsolePrinter, Tables\Column};

/**
 * One table that's being printed, with what `TablePrinter` works out along the way.
 *
 * @internal
 */
class Job
{
    /** @var Column[] */
    public array $columns = [];

    public function __construct(
        public Table          $table,
        public ConsolePrinter $printer,
        public Settings       $settings,
    )
    {
    }
}
