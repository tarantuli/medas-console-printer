<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Trees;

use Medas\Console\{Formats\Format, Formats\SafeColor, Printable, Tree};
use Medas\ConsolePrinter\ConsolePrinter;
use Medas\Core\Attributes\Service;

/**
 * Prints a tree with one node per line, and lines that connect each node to its parent.
 */
#[Service]
readonly class TreePrinter
{
    private Format $boxDrawingColor;

    public function __construct()
    {
        $this->boxDrawingColor = SafeColor::LightBlue;
    }

    /** Prints the root node and everything below it. */
    public function print(Tree $tree, ConsolePrinter $printer): void
    {
        $this->printLevel($tree->rootNode, $tree->label, $tree->children, $printer);
    }

    private function printLevel(
        mixed          $node,
        \Closure       $label,
        \Closure       $children,
        ConsolePrinter $printer,
        array          $levels = []
    ): void
    {
        $levelCount = count($levels);

        foreach ($levels as $j => $level) {
            if ($level) {
                $printer->printText(
                    $j === $levelCount - 1 ? ' └─' : '   ',
                    $this->boxDrawingColor
                );
            }
            else {
                $printer->printText(
                    $j === $levelCount - 1 ? ' ├─' : ' │ ',
                    $this->boxDrawingColor
                );
            }
        }

        $labelValue = $label($node);

        $labelValue instanceof Printable
            ? $printer->print($labelValue)
            : $printer->printText($labelValue);

        $printer->printEol();

        $childCount = count($children($node));

        foreach ($children($node) as $i => $child) {
            $this->printLevel(
                $child,
                $label,
                $children,
                $printer,
                array_merge($levels, [$i === $childCount - 1])
            );
        }
    }
}
