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

use Medas\Console\Commands\{ConsoleCommand, ConsoleCommandGroup};
use Medas\ConsolePrinter\Exceptions;
use Medas\Core\Attributes\Service;

/**
 * Finds the command that someone typed: by an alias, or by the path of its group and its name.
 *
 * The start of a name is enough for each part, as long as only one group or command starts with it: `serv:clear` finds
 * `services:clear-caches`. A name that matches exactly always wins. An alias has to be complete.
 */
#[Service]
readonly class Finder
{
    public function __construct(
        /** Has all commands, groups and aliases. */
        private Repository $repository,
    )
    {
    }

    /**
     * @throws Exceptions\FinderException When nothing matches, or more than one group or command does.
     */
    public function find(string $command): ConsoleCommand
    {
        if ($processor = $this->repository->findAlias($command)) {
            return $processor;
        }

        $groupNames = explode(':', $command);
        $processorName = array_pop($groupNames);
        $group = $this->findGroup($groupNames);

        if ($group === null) {
            throw new Exceptions\NoGroupNotFound($groupNames);
        }

        return $this->findProcessor($group, $processorName);
    }

    private function findGroup(array $groupNames): ConsoleCommandGroup|null
    {
        $group = null;

        foreach ($groupNames as $groupName) {
            $group = $this->findNextGroup($group, $groupName);
        }

        return $group;
    }

    private function findNextGroup(ConsoleCommandGroup|null $parent, string $name): ConsoleCommandGroup
    {
        $children = $this->repository->getGroups($parent);
        $candidateGroups = [];

        foreach ($children as $child) {
            if ($child->name() === $name) {
                return $child;
            }

            if (str_starts_with($child->name(), $name)) {
                $candidateGroups[] = $child;
            }
        }

        if (count($candidateGroups) === 0) {
            throw new Exceptions\GroupNotFound($parent, $name);
        }

        if (count($candidateGroups) >= 2) {
            throw new Exceptions\NoUniqueGroupFound($parent, $name, $candidateGroups);
        }

        return $candidateGroups[0];
    }

    private function findProcessor(ConsoleCommandGroup $group, string $name): ConsoleCommand
    {
        $processors = $this->repository->getProcessors($group);
        $candidateProcessors = [];

        foreach ($processors as $processor) {
            if ($processor->name() === $name) {
                return $processor;
            }

            if (str_starts_with($processor->name(), $name)) {
                $candidateProcessors[] = $processor;
            }
        }

        if (count($candidateProcessors) === 0) {
            throw new Exceptions\CommandNotFound($name, $group);
        }

        if (count($candidateProcessors) >= 2) {
            throw new Exceptions\NoUniqueCommandFound($name, $group, $candidateProcessors);
        }

        return $candidateProcessors[0];
    }
}
