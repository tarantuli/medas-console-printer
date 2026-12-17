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

use Medas\Console\Commands\{Argument, ConsoleCommand};
use Medas\ConsolePrinter\Exceptions\{
    InvalidArgumentValueGiven,
    TooFewArgumentsGiven,
    TooManyArgumentsGiven
};
use Medas\Core\Attributes\Service;

/**
 * Gives the values on the command line to the arguments that the command declares, in order.
 */
#[Service]
readonly class ArgumentsResolver
{
    /**
     * Returns the value of every declared argument. Arguments without a value get their default, and a variadic
     * argument gets an array with all values that are left.
     *
     * @param string[] $values
     * @return array<string, mixed> By the name of the argument, as `CommandInput` takes it
     * @throws TooFewArgumentsGiven When a required argument has no value.
     * @throws TooManyArgumentsGiven When there are more values than arguments.
     * @throws InvalidArgumentValueGiven When the validator of an argument refuses its value.
     */
    public function resolve(ConsoleCommand $command, array $values): array
    {
        $definitions = $command->arguments();
        $resolved = [];
        $index = 0;
        $count = count($values);

        foreach ($definitions as $definitionIndex => $definition) {
            if ($definition->isVariadic) {
                $remaining = array_slice($values, $index);
                $index = $count;

                if ($definition->required && $remaining === []) {
                    throw new TooFewArgumentsGiven(
                        $count,
                        $this->minimumArgumentCount($definitions),
                        $this->missingRequiredArguments($definitions, $definitionIndex)
                    );
                }

                foreach ($remaining as $value) {
                    $this->validateValue($definition, $value);
                }

                $resolved[$definition->name] = $remaining !== []
                    ? $remaining
                    : $definition->default;

                continue;
            }

            if ($index < $count) {
                $value = $values[$index++];

                $this->validateValue($definition, $value);

                $resolved[$definition->name] = $value;

                continue;
            }

            if ($definition->required) {
                throw new TooFewArgumentsGiven(
                    $count,
                    $this->minimumArgumentCount($definitions),
                    $this->missingRequiredArguments($definitions, $definitionIndex)
                );
            }

            $resolved[$definition->name] = $definition->default;
        }

        // Any positional values left over means more were given than declared. This can't happen when the
        // last Argument is variadic, since that branch always consumes everything remaining.
        if ($index < $count) {
            throw new TooManyArgumentsGiven(
                $count,
                count($definitions),
                array_slice($values, $index)
            );
        }

        return $resolved;
    }

    private function validateValue(Argument $definition, string $value): void
    {
        if ($definition->validator !== null && !$definition->validator->isValid($value)) {
            throw new InvalidArgumentValueGiven($definition->name, $value);
        }
    }

    /** @param Argument[] $definitions */
    private function minimumArgumentCount(array $definitions): int
    {
        $min = 0;

        foreach ($definitions as $definition) {
            if ($definition->required) {
                $min++;
            }
        }

        return $min;
    }

    /**
     * Returns the names of the required arguments from `$fromIndex` on. There are no values left at that point, so all
     * of them are missing.
     *
     * @param Argument[] $definitions
     * @return string[]
     */
    private function missingRequiredArguments(array $definitions, int $fromIndex): array
    {
        $missing = [];

        foreach (array_slice($definitions, $fromIndex) as $definition) {
            if ($definition->required) {
                $missing[] = $definition->name;
            }
        }

        return $missing;
    }
}
