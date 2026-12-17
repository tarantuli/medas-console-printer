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

use Medas\Console\Commands\{CommandInput, ConsoleCommand};
use Medas\Core\Attributes\Service;

/**
 * Turns what's typed after a command into its arguments and options.
 *
 * This happens in two steps, so `--help` also works when required arguments are missing: `parse()` handles the options,
 * and `validate()` the arguments.
 */
#[Service]
readonly class ArgumentParser
{
    public function __construct(
        /** Gives each value to the argument it's for. */
        private ArgumentParser\ArgumentsResolver $argumentsResolver,

        /** Checks the options against those of the command. */
        private ArgumentParser\OptionsNormalizer $optionsNormalizer,

        /** Tells values and options apart. */
        private ArgumentParser\PartsProcessor    $partsProcessor,
    )
    {
    }

    /**
     * Separates the values from the options, and checks the options.
     *
     * @param string[] $parts The command line, with the command itself as the first part
     */
    public function parse(ConsoleCommand $command, array $parts): ArgumentParser\ParsedInput
    {
        // The first argument is always the command name, ignore it.
        array_shift($parts);

        [$values, $options] = $this->partsProcessor->process($parts);
        $options = $this->optionsNormalizer->normalize($command, $options);

        return new ArgumentParser\ParsedInput($values, $options);
    }

    /**
     * Checks the values against the arguments of the command, and returns the complete input for it.
     */
    public function validate(ConsoleCommand $command, ArgumentParser\ParsedInput $parsed): CommandInput
    {
        $arguments = $this->argumentsResolver->resolve($command, $parsed->values);

        return new CommandInput($arguments, $parsed->options);
    }
}
