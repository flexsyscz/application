<?php declare(strict_types=1);

namespace Tests\Application\UI;

use Nette\Security\Resource;
use Tester\Assert;
use Tester\TestCase;
use Tests\Application\Fixtures\DemoControl;
use Tests\Application\Fixtures\DemoPresenter;

require __DIR__ . '/../../bootstrap.php';


/**
 * @testCase
 */
class ResourceTest extends TestCase
{
	public function testResourceId(): void
	{
		$presenter = new DemoPresenter;
		$control = new DemoControl;

		Assert::type(Resource::class, $presenter);
		Assert::type(Resource::class, $control);
		Assert::same(DemoPresenter::class, $presenter->getResourceId());
		Assert::same(DemoControl::class, $control->getResourceId());
	}
}


(new ResourceTest)->run();
