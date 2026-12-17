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

class Options
{
    public function __construct(
        public Printable|null $prompt = null,

        /**
         * The validator should accept one argument, the input, and return a boolean
         */
        public \Closure|null  $validator = null,

        /**
         * If the input is an empty string, and there is a default value, the default is used
         */
        public mixed          $default = null,
        public bool           $doTrim = true,
    )
    {
    }
}
