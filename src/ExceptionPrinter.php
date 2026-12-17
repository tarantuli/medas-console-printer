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

use Medas\Console\{Formats\SafeColor, Printer, Text};
use Medas\Core\{Attributes\Service, Exceptions\Suggestions, StringMaker};

/**
 * Prints an exception with everything that helps to find its cause: the trace, with the arguments of every call, the
 * message, and suggestions if it has any. The trace starts at the first call, so the message is at the bottom, where
 * it's visible in a terminal.
 *
 * When that fails, for example because the printer itself is the cause, it prints a single line without any formatting.
 *
 * @notFor Handling uncaught exceptions; use `CliExceptionPrinter` from `medas-error-reporting` for that. It isn't an
 *         `ExceptionHandler`.
 * @notFor Output that others can see. Arguments in the trace may hold secrets, unless their parameter is marked with
 *         `#[\SensitiveParameter]`.
 */
#[Service]
readonly class ExceptionPrinter
{
    /** Prints the exception. It never throws one itself. */
    public function print(\Throwable $exception): void
    {
        try {
            // Fetch the service as late as possible, here, and not in the constructor through injection.
            // The printer itself could be the cause of the exception.
            $printer = service(Printer::class);

            $this->printVerboseExceptionInformation($exception, $printer);
        }
        catch (\Throwable) {
            // Last ditch effort to print something useful
            $this->printAnyExceptionInformation($exception);
        }
    }

    private function printVerboseExceptionInformation(\Throwable $exception, Printer $printer): void
    {
        $this->printBacktrace($exception, $printer);
        $this->printExceptionInformation($exception, $printer);
        $this->printSuggestions($exception, $printer);
    }

    private function printBacktrace(\Throwable $exception, Printer $printer): void
    {
        foreach (array_reverse($exception->getTrace()) as $trace) {
            if (isset($trace['file'])) {
                $printer->printLine(new Text($trace['file'] . ':' . $trace['line'], SafeColor::LightGray));
            }

            $printer->printLine(new Text(' ' . (
                isset($trace['class'])
                ? $trace['class'] . $trace['type']
                : ''
            ) . $trace['function'] . '()', SafeColor::LightYellow));

            foreach ($trace['args'] ?? [] as $i => $argument) {
                $printer->printLine(
                    new Text('   ' . $i, SafeColor::Cyan),
                    new Text('  ' . StringMaker::instance()->fromVariable($argument, StringMaker\Settings::forDisplay())),
                );
            }

            $printer->printLine();
        }
    }

    private function printExceptionInformation(\Throwable $exception, Printer $printer): void
    {
        $printer
            ->printLine(new Text($exception->getFile() . ':' . $exception->getLine(), SafeColor::LightGray))
            ->printLine(new Text(' Exception: ' . $exception::class, SafeColor::LightYellow))
            ->printLine(new Text('   >', SafeColor::Cyan), new Text('  ' . $exception->getMessage()))
            ->printLine();
    }

    private function printSuggestions(\Throwable $exception, Printer $printer): void
    {
        if (!$exception instanceof Suggestions) {
            return;
        }

        $printer->printLine(new Text(' Suggestions:', SafeColor::LightYellow));

        foreach ($exception->suggestions() as $key => $value) {
            if (is_string($key)) {
                $suggestion = $key;
                $indentation = (int) $value;
            }
            else {
                $suggestion = $value;
                $indentation = 0;
            }

            $prefix = '   ' . str_repeat('   ', $indentation) . '>  ';

            $printer
                ->printLine(new Text($prefix, SafeColor::Cyan), new Text($suggestion));
        }

        $printer->printLine();
    }

    private function printAnyExceptionInformation(\Throwable $exception): void
    {
        echo $exception->getFile(), ':', $exception->getLine(), ' ', $exception->getMessage(), "\n";
    }
}
