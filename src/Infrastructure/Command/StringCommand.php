<?php

namespace Devgen124\TestComposerPackage\Infrastructure\Command;

use Devgen124\TestComposerPackage\Application\Service\StringService;

class StringCommand {
	public static function execute(StringService $service) {
		echo $service->toUpper() . PHP_EOL;
	}
}