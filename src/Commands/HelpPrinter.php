<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Commands;

use Medas\Console\{Commands\ConsoleCommand, Formats\SafeColor};
use Medas\ConsolePrinter\ConsolePrinter;
use Medas\Core\Attributes\Service;

/**
 * Prints the help of a command: its description, arguments and options.
 *
 * @notFor The options that every command has, like `--help` itself. Those aren't listed.
 */
#[Service]
readonly class HelpPrinter
{
    public function __construct(
        private ConsolePrinter $printer,
    )
    {
    }

    /** Prints the help of the given command, without running it. */
    public function print(ConsoleCommand $command): void
    {
        $this->printer
            ->printEol()
            ->printText($command->description())
            ->printEol()->printEol();

        if ($command->arguments()) {
            $this->printer
                ->printText('Arguments', SafeColor::Green)
                ->printEol();

            foreach ($command->arguments() as $argument) {
                $declaration = $argument->required ? $argument->name : '[' . $argument->name . ']';

                $this->printer
                    ->printText('   ' . str_pad($declaration, 16), SafeColor::LightYellow)
                    ->printText('   ' . $argument->description)
                    ->printEol();
            }

            $this->printer->printEol();
        }

        if ($command->options()) {
            $this->printer
                ->printText('Options', SafeColor::Green)
                ->printEol();

            foreach ($command->options() as $option) {
                if ($option->shortCode) {
                    $code = '(--' . $option->longCode . '|-' . $option->shortCode . ')';
                }
                else {
                    $code = '--' . $option->longCode;
                }

                if ($option->valueRequired) {
                    $code .= '=VALUE';
                }
                elseif ($option->valueAllowed) {
                    $code .= '[=VALUE]';
                }

                $this->printer
                    ->printText('   ' . str_pad($code, 16), SafeColor::LightYellow)
                    ->printText('   ' . $option->description)
                    ->printEol();
            }

            $this->printer->printEol();
        }
    }
}
