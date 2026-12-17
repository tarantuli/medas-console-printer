<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */

declare(strict_types=1);

use Medas\Console\Text;
use Medas\ConsolePrinter\ConsoleReader;
use Medas\ConsolePrinter\Reader\{InputValidators, Options};

require_once __DIR__ . '/../../bootstrap.php';

$port = service(ConsoleReader::class)->read(new Options(
    prompt: Text::create('Port: '),
    validator: service(InputValidators::class)->integer(1, 65535),
    default: '8080',
));

echo 'read ', $port;
