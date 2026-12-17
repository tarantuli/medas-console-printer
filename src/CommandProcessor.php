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

/**
 * Runs the console command that's named on the command line. This is what `bin/medas` calls.
 *
 * Without a command, it lists all commands. `--help` prints the help of a command instead of running it, and `--debug`
 * prints the collected debug information afterwards.
 *
 * @sideEffect Ends the process with exit code `1` when there's no such command, or when the command throws
 *             `CommandFailed`. The message is printed in red, without a stack trace.
 * @notFor Wrong arguments and options. Those exceptions, and any other one a command throws, pass through to the
 *         exception handler of the application.
 * @see \Medas\Console\Commands\CommandFailed
 */
#[Service]
readonly class CommandProcessor
{
    private const string DEFAULT_COMMAND = 'console:command-list';

    public function __construct(
        /** Turns the rest of the command line into the arguments and options of the command. */
        private Commands\ArgumentParser  $argumentParser,

        /** Finds the command, also by an alias or the start of its name. */
        private Commands\Finder          $commandFinder,

        /** Handles `--help`. */
        private Commands\HelpPrinter     $helpPrinter,

        /** Prints why a command wasn't found or failed. */
        private ConsolePrinter           $printer,

        /** Has the messages for `--debug`. It only collects them in development mode. */
        private DebugInformationGatherer $debugInformationGatherer,
    )
    {
    }

    /**
     * @param string[] $givenArguments The command and everything after it, so without the name of the script
     */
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
