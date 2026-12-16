<?php

declare(strict_types=1);

namespace Medas\ConsolePrinterTest\Functional;

use PHPUnit\Framework\TestCase;

abstract class BaseTestClass extends TestCase
{
    public function execute(string $command, int|null &$exitCode = null): array
    {
        $pathToConsole = realpath(__DIR__ . '/../../bin/medas');

        exec(
            escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($pathToConsole) . ' ' . $command,
            $output,
            $exitCode
        );

        return $output;
    }
}
