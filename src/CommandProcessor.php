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

use Medas\Console\{Commands\CommandFailed, Formats\SafeColor, Text};
use Medas\Core\{Attributes\Service, Events\DebugInformationGatherer};

#[Service]
readonly class CommandProcessor
{
    private const string DEFAULT_COMMAND = 'console:command-list';

    public function __construct(
        private Commands\ArgumentParser  $argumentParser,
        private Commands\Finder          $commandFinder,
        private Commands\HelpPrinter     $helpPrinter,
        private ConsolePrinter           $printer,
        private DebugInformationGatherer $debugInformationGatherer,
    )
    {
    }

    public function process(array $givenArguments): void
    {
        try {
            $argument = $givenArguments[0] ?? self::DEFAULT_COMMAND;
            $command = $this->commandFinder->find($argument);
        }
        catch (Exceptions\FinderException $exception) {
            $this->printer->printLine(Text::create("Could not execute command \"$argument\":", SafeColor::Red));
            $this->printer->printLine(Text::create('   ' . $exception->getMessage(), SafeColor::Red));

            // Scripts that call bin/medas, such as a deploy, must see this as a failure.
            exit(1);
        }

        $parsed = $this->argumentParser->parse($command, $givenArguments);

        if ($parsed->getOption('help')) {
            $this->helpPrinter->print($command);

            return;
        }

        $commandInput = $this->argumentParser->validate($command, $parsed);

        try {
            $command->process($commandInput);
        }
        catch (CommandFailed $exception) {
            $this->printer->printLine(Text::create($exception->getMessage(), SafeColor::Red));

            exit(1);
        }

        if ($commandInput->getOption('debug')) {
            echo "\n\n[Debug information]\n";

            foreach ($this->debugInformationGatherer->events as $event) {
                echo $event, "\n";
            }
        }
    }
}
