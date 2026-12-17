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

use Medas\Core\Exceptions\BaseException;

class MultipleShortCodesWithValueGiven extends BaseException
{
    public function __construct(string $codes, string $value)
    {
        parent::__construct($codes, $value);
    }

    public function pattern(): string
    {
        return 'Multiple short codes %s given plus a value %s';
    }
}
