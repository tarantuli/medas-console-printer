<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Diffs;

use Medas\Console\{Diff, Formats\SafeColor, Text};
use Medas\ConsolePrinter\ConsolePrinter;
use Medas\Core\Attributes\Service;

/**
 * Prints a diff: added lines in green, removed ones in red, and positions in blue. The header with the names of the two
 * files is left out.
 */
#[Service]
readonly class DiffPrinter
{
    /** Prints every line of the diff on a line of its own. */
    public function print(Diff $diff, ConsolePrinter $printer): void
    {
        $isInHeader = true;

        foreach (explode("\n", $diff->output) as $line) {
            $type = substr($line, 0, 1);

            if ($type === '@') {
                $isInHeader = false;
            }

            // Only in the header, because a removed line that starts with "--", like an SQL comment, looks the same
            if ($isInHeader && in_array(substr($line, 0, 3), ['+++', '---'])) {
                continue;
            }

            $color = match ($type) {
                '+' => SafeColor::Green,
                '-' => SafeColor::Red,
                '@' => SafeColor::Blue,
                '', ' ' => SafeColor::Gray,
                default => SafeColor::White,
            };

            $printer->printLine(Text::create($line, $color));
        }
    }
}
