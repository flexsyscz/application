<?php declare(strict_types=1);

namespace Tests\Application\Fixtures;

use Flexsyscz\Application\UI\Accessory\JsScope;
use stdClass;


/**
 * Stand-in for a presenter using JsScope, the real one needs a template factory.
 */
final class ScopedComponent
{
	use JsScope;

	public stdClass $template;


	public function __construct(
		private readonly ?string $name,
	) {
		$this->template = new stdClass;
	}


	public function getName(): ?string
	{
		return $this->name;
	}


	public function scope(?string $scope = null): void
	{
		$this->setJsScope($scope);
	}
}
