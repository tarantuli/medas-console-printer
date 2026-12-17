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

class Column
{
    public function __construct(
        public string         $header,
        public int            $width,
        public Align          $align = Align::Left,
        public bool           $truncate = false,

        /**
         * The declarative column this was built from, or null for a plain string header.
         * The presence of a `ColumnDef` is what switches this column from the legacy auto-align/
         * never-truncate behaviour to the explicit width/align/truncate/style it declares.
         */
        public ColumnDef|null $columnDef = null,
    )
    {
    }
}
