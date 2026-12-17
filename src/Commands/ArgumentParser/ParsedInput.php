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
 * The result of parsing raw command-line parts: the positional values (not yet mapped
 * onto the command's named Arguments) and the recognised options. Sits between
 * ArgumentParser::parse() and ArgumentParser::validate() - the seam that lets --help be
 * handled before the arguments are validated.
 */
readonly class ParsedInput
{
    public function __construct(
        /** @var string[] */
        public array $values,

        /** @var array<string, string|bool> */
        public array $options,
    )
    {
    }

    public function getOption(string $name): string|bool|null
    {
        return $this->options[$name] ?? null;
    }
}
