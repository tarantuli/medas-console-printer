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

use Medas\Console\Formats\Format;
use Medas\Core\Exceptions\BaseException;

class UnknownFormat extends BaseException
{
    public function __construct(Format $format)
    {
        parent::__construct($format);
    }

    public function pattern(): string
    {
        return 'Unknown format %s';
    }
}
