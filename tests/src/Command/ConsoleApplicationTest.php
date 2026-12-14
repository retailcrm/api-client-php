<?php

/**
 * PHP version 7.3
 *
 * @category ConsoleApplicationTest
 * @package  RetailCrm\Tests\Command
 */

namespace RetailCrm\Tests\Command;

use PHPUnit\Framework\TestCase;

/**
 * Exercises command registration through the installed CLI entry point.
 *
 * @category ConsoleApplicationTest
 * @package  RetailCrm\Tests\Command
 */
class ConsoleApplicationTest extends TestCase
{
    /**
     * Verify that all client commands are available alongside Symfony's built-ins.
     */
    public function testListsClientCommands(): void
    {
        $script = dirname(__DIR__, 3) . '/bin/retailcrm-client';
        exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($script) . ' list --raw 2>&1', $lines, $status);

        self::assertSame(0, $status, implode(PHP_EOL, $lines));
        $commands = [];
        foreach ($lines as $line) {
            $commands[] = strtok(trim($line), ' ');
        }

        foreach (['compiler:prompt', 'models:clear', 'models:generate', 'models:verify'] as $name) {
            self::assertContains($name, $commands);
        }
    }
}
