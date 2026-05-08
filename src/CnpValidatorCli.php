#!/usr/bin/env php
<?php

declare(strict_types=1);

require_once __DIR__ . '/CnpValidator.php';

final class CnpValidatorCli
{
    public static function run(array $args): int
    {
        if (PHP_SAPI !== 'cli') {
            fwrite(STDERR, "This script must be run from the command line.\n");
            return 1;
        }

        $cnp = $args[1] ?? null;

        if ($cnp === null) {
            fwrite(STDERR, "Usage: php " . basename($args[0] ?? 'CnpValidatorCli.php') . " <CNP>\n");
            return 1;
        }

        echo isCnpValid($cnp);
        return 0;
    }
}

exit(CnpValidatorCli::run($argv));
