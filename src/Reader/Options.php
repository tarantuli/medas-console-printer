<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Reader;

use Medas\Console\Printable;

/**
 * What `ConsoleReader` should ask for, and which input it accepts.
 *
 * @see \Medas\ConsolePrinter\ConsoleReader
 * @see InputValidators
 */
class Options
{
    public function __construct(
        /**
         * Printed before each attempt. There's no space or line break added after it.
         */
        public Printable|null $prompt = null,

        /**
         * A closure that gets the input and returns whether it's valid. The default has to be valid too.
         */
        public \Closure|null  $validator = null,

        /**
         * Used when the input is empty. It must be a string. It isn't shown, so mention it in the prompt.
         */
        public mixed          $default = null,

        /**
         * Whether white space around the input is removed. Without this, the line break at the end stays too, so the
         * input is never empty and the default is never used.
         */
        public bool           $doTrim = true,
    )
    {
    }
}
