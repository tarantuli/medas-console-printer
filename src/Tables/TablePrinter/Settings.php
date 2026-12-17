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

use Medas\Console\{Formats\Decoration, Formats\Format, Formats\HexColor, Style};

/**
 * The colours of a table. They can only be changed by calling `TablePrinter` directly, as `ConsolePrinter` always uses
 * the defaults.
 *
 * @see \Medas\ConsolePrinter\Tables\TablePrinter
 */
class Settings
{
    public function __construct(
        /** For the line below the header. */
        public Format     $lineColor = new HexColor('#005f00'),

        /** For the texts in the header. */
        public Format     $headerColor = Decoration::Bold,

        /**
         * For cells that have no style from their column, and aren't a `Text` with its own formats. Only the colours
         * and decorations are used, since the column decides about the layout.
         */
        public Style|null $defaultCellStyle = null,
    )
    {
    }
}
