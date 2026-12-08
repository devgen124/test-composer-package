<?php

namespace Devgen124\TestComposerPackage\Application\Service;

use Stringy\Stringy;

class StringService {

	private Stringy $stringy;

	public function __construct( string $string ) {
		$this->stringy = Stringy::create($string);
	}

	public function encode() {
		return $this->stringy->base64Encode();
	}

	public function toUpper() {
		return $this->stringy->toUpperCase();
}
}