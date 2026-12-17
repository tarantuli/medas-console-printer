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

use Medas\ConsolePrinter\Exceptions\MultipleShortCodesWithValueGiven;
use Medas\Core\Attributes\Service;

/**
 * Tells the values and the options on a command line apart, by their dashes.
 *
 * - `--name` and `--name=value` are options.
 * - `-n` and `-n=value` are options by their short code, and `-abc` is three of them.
 * - Everything else is a value, and so is everything after a `--`, also when it starts with a dash.
 *
 * @notFor Checking whether the command has these options; `OptionsNormalizer` does that.
 * @see OptionsNormalizer
 */
#[Service]
readonly class PartsProcessor
{
    /**
     * Returns the values, and the options by the code that was used, with `true` for an option without a value. When an
     * option is given twice, the last one counts.
     *
     * @param string[] $parts
     * @return array{0: string[], 1: array<string, string|bool>}
     * @throws MultipleShortCodesWithValueGiven When several short codes in one have a value, like `-abc=value`.
     */
    public function process(array $parts): array
    {
        $afterDoubleDash = false;
        $arguments = [];
        $options = [];

        foreach ($parts as $part) {
            if ($afterDoubleDash) {
                $arguments[] = $part;

                continue;
            }

            if ($part === '--') {
                $afterDoubleDash = true;

                continue;
            }

            if (str_starts_with($part, '--')) {
                $option = substr($part, 2);

                if (str_contains($option, '=')) {
                    [$name, $value] = explode('=', $option, 2);
                }
                else {
                    $name = $option;
                    $value = true;
                }

                $options[$name] = $value;

                continue;
            }

            if (str_starts_with($part, '-')) {
                $option = substr($part, 1);

                if (str_contains($option, '=')) {
                    [$name, $value] = explode('=', $option, 2);
                }
                else {
                    $name = $option;
                    $value = true;
                }

                if (strlen($name) > 1) {
                    if ($value !== true) {
                        throw new MultipleShortCodesWithValueGiven($name, $value);
                    }

                    $letters = str_split($name);

                    foreach ($letters as $letter) {
                        $options[$letter] = true;
                    }
                }
                else {
                    $options[$name] = $value;
                }

                continue;
            }

            $arguments[] = $part;
        }

        return [$arguments, $options];
    }
}
