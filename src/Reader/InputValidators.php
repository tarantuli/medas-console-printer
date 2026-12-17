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

use Medas\Core\Attributes\Service;

#[Service]
readonly class InputValidators
{
    public function emailAddress(): \Closure
    {
        return fn(string $input) => (bool) filter_var($input, FILTER_VALIDATE_EMAIL);
    }

    public function string(int $minLength = 1, int|null $maxLength = null): \Closure
    {
        return fn(string $input)
            => mb_strlen($input) >= $minLength
                && ($maxLength === null || mb_strlen($input) <= $maxLength);
    }

    public function integer(int $minValue = 0, int|null $maxValue = null): \Closure
    {
        return fn(string $input)
            => preg_match('/^-?\d+$/', $input)
                && (int) $input >= $minValue
                && ($maxValue === null || (int) $input <= $maxValue);
    }

    public function boolean(): \Closure
    {
        return fn(string $input) => in_array($input, ['y', 'n'], true);
    }
}
