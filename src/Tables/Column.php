<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Tables;

use Medas\Console\{Align, ColumnDef};

/**
 * A column of the table that's being printed, with its final width.
 */
class Column
{
    public function __construct(
        public string         $header,
        public int            $width,
        public Align          $align = Align::Left,
        public bool           $truncate = false,

        /**
         * What this column was made from, or `null` for a plain header. Only with a `ColumnDef`, the alignment and
         * truncation above are used. Otherwise, numbers are aligned to the right and nothing is cut off.
         */
        public ColumnDef|null $columnDef = null,
    )
    {
    }
}
