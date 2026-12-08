<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

$string = 'Hello, World!';

$service = new \Devgen124\TestComposerPackage\Application\Service\StringService($string);

\Devgen124\TestComposerPackage\Infrastructure\Command\StringCommand::execute($service);