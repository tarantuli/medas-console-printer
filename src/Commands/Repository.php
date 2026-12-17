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

use Medas\Console\{CommandRepository, Commands\ConsoleCommand, Commands\ConsoleCommandGroup};
use Medas\ConsolePrinter\Exceptions;
use Medas\Core\{Attributes\Service, Interfaces\ImplementorFinder, Interfaces\PrimesCache};

/**
 * Has every console command, group and alias of the application. It finds them by looking for the services that
 * implement `ConsoleCommand` and `ConsoleCommandGroup`.
 *
 * @cache The class names of the commands and groups, and the aliases, are in the `'default'` cache until it's cleared.
 *        So a new command or alias may not work before that.
 * @state Keeps the commands, groups and aliases for the lifetime of the process.
 */
#[Service]
class Repository implements CommandRepository, PrimesCache
{
    private array $groups;
    private array $processors;
    private array $aliases;

    public function __construct(
        /** Finds the commands and groups. */
        private readonly ImplementorFinder $implementorFinder,
    )
    {
    }

    /**
     * Returns the command with this alias, or `null` when there's none.
     *
     * @throws Exceptions\FoundInvalidAlias When any command has an alias that isn't allowed.
     * @throws Exceptions\FoundDuplicateAliases When two commands have the same alias.
     */
    public function findAlias(string $command): ConsoleCommand|null
    {
        if (!isset($this->aliases)) {
            $this->aliases = cache(
                [$this::class, 'getAllAliases'],
                fn() => $this->findAllAliases()
            );
        }

        if (!array_key_exists($command, $this->aliases)) {
            return null;
        }

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return service($this->aliases[$command]);
    }

    private function findAllAliases(): array
    {
        $aliases = [];

        foreach ($this->getAllCommands() as $processor) {
            foreach ($processor->aliases() as $alias) {
                if (!preg_match('/^[a-z0-9][a-z0-9.-]*[a-z0-9]$/', $alias)) {
                    throw new Exceptions\FoundInvalidAlias($alias);
                }

                if (array_key_exists($alias, $aliases)) {
                    throw new Exceptions\FoundDuplicateAliases(
                        $alias,
                        $processor::class,
                        $aliases[$alias]
                    );
                }

                $aliases[$alias] = $processor::class;
            }
        }

        return $aliases;
    }

    /**
     * Returns the groups directly in another one, or those at the top for `null`.
     *
     * @return ConsoleCommandGroup[]
     */
    public function getGroups(ConsoleCommandGroup|null $parent = null): array
    {
        $groups = [];

        foreach ($this->getAllGroups() as $group) {
            if ($group->parent() === $parent) {
                $groups[] = $group;
            }
        }

        return $groups;
    }

    /**
     * Returns every group, at any level.
     *
     * @return ConsoleCommandGroup[]
     */
    public function getAllGroups(): array
    {
        if (!isset($this->groups)) {
            $groupNames = cache(
                [$this::class, 'getAllGroupNames'],
                fn() => $this->implementorFinder->find(ConsoleCommandGroup::class)
            );

            $this->groups = [];

            foreach ($groupNames as $groupName) {
                $this->groups[] = service($groupName);
            }
        }

        return $this->groups;
    }

    /**
     * Returns the commands directly in a group.
     *
     * @return ConsoleCommand[]
     */
    public function getProcessors(ConsoleCommandGroup $parent): array
    {
        $processors = [];

        foreach ($this->getAllCommands() as $processor) {
            if ($processor->group() === $parent) {
                $processors[] = $processor;
            }
        }

        return $processors;
    }

    /**
     * Returns every command, sorted by what to type for it.
     *
     * @return ConsoleCommand[]
     */
    public function getAllCommands(): array
    {
        if (!isset($this->processors)) {
            $processorNames = cache(
                [$this::class, 'getAllProcessorNames'],
                fn() => $this->implementorFinder->find(ConsoleCommand::class)
            );

            $this->processors = [];

            foreach ($processorNames as $processorName) {
                $this->processors[] = service($processorName);
            }

            usort(
                $this->processors,
                fn(ConsoleCommand $a, ConsoleCommand $b)
                    => strcasecmp($a->fullCommand(), $b->fullCommand())
            );
        }

        return $this->processors;
    }

    public function primeCache(): void
    {
        $this->getAllGroups();
        $this->getAllCommands();
    }
}
