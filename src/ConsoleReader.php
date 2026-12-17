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

use Medas\Core\Attributes\Service;

/**
 * Asks for input on the console, and waits until someone has typed a line that's valid.
 *
 * @state Keeps the standard input open for the lifetime of the service.
 * @notFor Secrets, since what's typed is visible.
 */
#[Service]
readonly class ConsoleReader
{
    /**
     * @var resource
     */
    private mixed $stdin;

    public function __construct(
        /** Prints the prompt. */
        private ConsolePrinter $printer,
    )
    {
        $stdin = fopen('php://stdin', 'r');

        if ($stdin === false) {
            throw new \RuntimeException('Failed to open stdin for reading.');
        }

        $this->stdin = $stdin;
    }

    public function __destruct()
    {
        if (is_resource($this->stdin)) {
            fclose($this->stdin);
        }
    }

    /**
     * Returns the line that was typed. After invalid input, it asks again.
     *
     * @throws \RuntimeException When the input ends, for example because nobody is there to type.
     */
    public function read(Reader\Options $options): string
    {
        do {
            if ($options->prompt) {
                $this->printer->print($options->prompt);
            }

            $input = fgets($this->stdin);

            if ($input === false) {
                throw new \RuntimeException('Failed to read from stdin: stream closed or EOF reached.');
            }

            if ($options->doTrim) {
                $input = trim($input);
            }

            if ($input === '' && $options->default !== null) {
                $input = $options->default;
            }

            $isValid = !$options->validator || ($options->validator)($input);
        } while (!$isValid);

        return $input;
    }
}
