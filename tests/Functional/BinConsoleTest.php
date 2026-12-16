<?php

declare(strict_types=1);

namespace Medas\ConsolePrinterTest\Functional;

class BinConsoleTest extends BaseTestClass
{
    public function testExecuteConsole(): void
    {
        $output = $this->execute('console:command-list', $exitCode);

        self::assertStringContainsString('Available', implode("\n", $output));
        self::assertSame(0, $exitCode);
    }

    public function testAnUnknownCommandFails(): void
    {
        foreach (['unknown', 'unknown:command', 'console:unknown'] as $command) {
            $output = $this->execute($command, $exitCode);

            self::assertStringContainsString(
                "Could not execute command \"$command\"",
                implode("\n", $output)
            );

            self::assertSame(1, $exitCode);
        }
    }
}
