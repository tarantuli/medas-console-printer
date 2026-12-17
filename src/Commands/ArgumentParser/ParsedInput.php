<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Commands\ArgumentParser;

/**
 * What's on the command line after the command, with the values and options apart. The options have been checked, but
 * the values haven't been given to arguments yet. This is in between the two steps of `ArgumentParser`.
 *
 * @see \Medas\ConsolePrinter\Commands\ArgumentParser
 */
readonly class ParsedInput
{
    public function __construct(
        /** @var string[] The values for the arguments, in order */
        public array $values,

        /** @var array<string, string|bool> The options by long code, with `true` for one without a value */
        public array $options,
    )
    {
    }

    /**
     * Returns the value of an option, `true` when it has none, or `null` when it wasn't given.
     */
    public function getOption(string $name): string|bool|null
    {
        return $this->options[$name] ?? null;
    }
}
