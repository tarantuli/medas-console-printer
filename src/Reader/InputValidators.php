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

/**
 * Ready-made validators for `Options`. Each method returns a closure that takes the input and says whether it's valid.
 *
 * @notFor Converting the input. What `ConsoleReader` returns is still a string.
 * @see Options
 */
#[Service]
readonly class InputValidators
{
    /** Accepts an e-mail address. */
    public function emailAddress(): \Closure
    {
        return fn(string $input) => (bool) filter_var($input, FILTER_VALIDATE_EMAIL);
    }

    /** Accepts a text with a number of characters within these limits. */
    public function string(int $minLength = 1, int|null $maxLength = null): \Closure
    {
        return fn(string $input)
            => mb_strlen($input) >= $minLength
                && ($maxLength === null || mb_strlen($input) <= $maxLength);
    }

    /** Accepts a whole number within these limits. By default, that excludes negative ones. */
    public function integer(int $minValue = 0, int|null $maxValue = null): \Closure
    {
        return fn(string $input)
            => preg_match('/^-?\d+$/', $input)
                && (int) $input >= $minValue
                && ($maxValue === null || (int) $input <= $maxValue);
    }

    /** Accepts `y` or `n`, in lower case only. */
    public function boolean(): \Closure
    {
        return fn(string $input) => in_array($input, ['y', 'n'], true);
    }
}
