<?php declare(strict_types=1);

namespace Tests\Application\UI;

use Tester\Assert;
use Tester\TestCase;
use Tests\Application\Fixtures\ScopedComponent;

require __DIR__ . '/../../bootstrap.php';


/**
 * @testCase
 */
class JsScopeTest extends TestCase
{
	public function testPresenterName(): void
	{
		$component = new ScopedComponent('Admin:UserList');
		$component->scope();

		Assert::same('admin.userList', $component->template->scope);
	}


	public function testExplicitScope(): void
	{
		$component = new ScopedComponent('Admin:UserList');
		$component->scope('Front:Sign');

		Assert::same('front.sign', $component->template->scope);
	}


	public function testWithoutName(): void
	{
		$component = new ScopedComponent(null);
		$component->scope();

		Assert::same('', $component->template->scope);
	}
}


(new JsScopeTest)->run();
