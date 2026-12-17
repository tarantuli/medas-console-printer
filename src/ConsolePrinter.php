<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter;

use Medas\Console\{Blocks, Diff, Printable, Printer, Table, Text, Tree};
use Medas\Core\Attributes\{ConfigValue, Service};

#[Service]
readonly class ConsolePrinter implements Printer
{
    public function __construct(
        private Diffs\DiffPrinter   $diffPrinter,
        private Tables\TablePrinter $tablePrinter,
        private Texts\TextPrinter   $textPrinter,
        private Trees\TreePrinter   $treePrinter,

        #[ConfigValue(ConfigOptions\NullGlyph::class)]
        private string              $nullGlyph,
    )
    {
    }

    public function print(Printable ...$blocks): Printer
    {
        foreach ($blocks as $block) {
            $this->printBlock($block);
        }

        return $this;
    }

    private function printBlock(Printable|null $block): void
    {
        if ($block === null) {
            echo $this->nullGlyph;

            return;
        }

        if ($block instanceof Text) {
            $this->textPrinter->print($block);

            return;
        }

        if ($block instanceof Table) {
            $this->tablePrinter->print($block, $this);

            return;
        }

        if ($block instanceof Tree) {
            $this->treePrinter->print($block, $this);

            return;
        }

        if ($block instanceof Diff) {
            $this->diffPrinter->print($block, $this);

            return;
        }

        if ($block instanceof Blocks) {
            foreach ($block->blocks as $subBlock) {
                $this->printBlock($subBlock);
            }

            return;
        }

        throw new Exceptions\NoPrintingImplementationForBlockType($block);
    }

    public function printLine(Printable ...$blocks): self
    {
        $this->print(...$blocks);

        echo "\n";

        return $this;
    }

    public function printText(string|\Stringable $text, mixed $format = null): Printer
    {
        $this->print(Text::create($text, $format));

        return $this;
    }

    public function printTextLine(string $text, mixed $format = null): Printer
    {
        $this->print(Text::create($text, $format));

        echo "\n";

        return $this;
    }

    public function printEol(): Printer
    {
        echo "\n";

        return $this;
    }
}
