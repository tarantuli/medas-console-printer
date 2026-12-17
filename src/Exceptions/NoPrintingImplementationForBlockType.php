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

use Medas\Console\Printable;
use Medas\Core\Exceptions\BaseException;

class NoPrintingImplementationForBlockType extends BaseException
{
    public function __construct(Printable $block)
    {
        parent::__construct($block::class);
    }

    public function pattern(): string
    {
        return 'no printing implementation found for block type %s';
    }
}
