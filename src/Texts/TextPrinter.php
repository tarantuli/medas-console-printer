<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Texts;

use Medas\Console\{Formats\Format, Style, Text};
use Medas\ConsolePrinter\Formats\BashFormat;
use Medas\Core\Attributes\Service;

/**
 * Prints a text with its formats, and resets them afterwards. Without formats, it prints the text as it is.
 */
#[Service]
readonly class TextPrinter
{
    public function __construct(
        /** Has the ANSI codes of the formats. */
        private BashFormat $bashFormat,
    )
    {
    }

    /**
     * @throws \Medas\ConsolePrinter\Exceptions\UnknownFormat When the terminal can't show one of the formats.
     */
    public function print(Text $block): void
    {
        [$text, $formats] = $this->resolve($block->text, $block->format);

        if ($formats === []) {
            echo $text;
        }
        else {
            $this->format($text, $formats);
        }
    }

    /**
     * Replaces every `Style` by its separate formats, and applies its layout to the text. Other formats stay as they
     * are.
     *
     * @param  Format[]  $formats
     * @return array{0: string, 1: Format[]}
     */
    private function resolve(string $text, array $formats): array
    {
        $resolvedFormats = [];

        foreach ($formats as $format) {
            if ($format === null) {
                continue;
            }

            if ($format instanceof Style) {
                $text = $format->applyLayout($text);

                array_push($resolvedFormats, ...$format->colorFormats());

                continue;
            }

            $resolvedFormats[] = $format;
        }

        return [$text, $resolvedFormats];
    }

    /** @param Format[] $formats */
    private function format(string $string, array $formats): void
    {
        $codes = array_map(fn(Format $format) => $this->bashFormat->getCode($format), $formats);

        printf("\e[%sm%s\e[0m", implode(';', $codes), $string);
    }
}
