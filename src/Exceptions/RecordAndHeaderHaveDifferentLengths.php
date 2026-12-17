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

use Medas\Console\ColumnDef;
use Medas\Core\Exceptions\BaseException;

class RecordAndHeaderHaveDifferentLengths extends BaseException
{
    public function __construct(int $index, array $record, array $header)
    {
        $recordStr = implode(
            ', ',
            array_map(fn(mixed $v) => is_string($v) ? $v : gettype($v), $record)
        );

        $headerStr = implode(
            ', ',
            array_map(fn(mixed $v) => $v instanceof ColumnDef ? $v->header : (string) $v, $header)
        );

        parent::__construct($index, $recordStr, $headerStr);
    }

    public function pattern(): string
    {
        return 'Record %s with values [%s], and header [%s] have different lengths';
    }
}
