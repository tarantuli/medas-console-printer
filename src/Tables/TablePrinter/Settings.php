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

use Medas\Console\{ColumnDef, Formats\Decoration, Formats\Format, Formats\HexColor, Style, Text};

class Settings
{
    public function __construct(
        public Format     $lineColor = new HexColor('#005f00'),
        public Format     $headerColor = Decoration::Bold,

        /**
         * Colour/decoration applied to any cell whose column has no {@see ColumnDef}
         * style of its own (and which isn't an already-formatted {@see Text}).
         * Only `Style::colorFormats()` is consulted — a `Style`'s own layout is not used here,
         * since cell layout is always owned by the column.
         */
        public Style|null $defaultCellStyle = null,
    )
    {
    }
}
