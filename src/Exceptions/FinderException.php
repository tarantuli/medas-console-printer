<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

namespace Medas\ConsolePrinter\Exceptions;

use Medas\Core\Exceptions\BaseException;

/**
 * Thrown when the command someone typed can't be found, or could be more than one. `CommandProcessor` prints the
 * message and ends with exit code `1`.
 */
abstract class FinderException extends BaseException
{
}
