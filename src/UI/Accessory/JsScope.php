<?php declare(strict_types=1);

namespace Flexsyscz\Application\UI\Accessory;

use Nette\Utils\Strings;


/**
 * Sets the template variable $scope to the presenter name in dotted lower camel case,
 * e.g. 'Admin:UserList' becomes 'admin.userList'.
 */
trait JsScope
{
	/**
	 * @param string|null $scope name in the presenter format ('Admin:UserList'), the presenter name by default
	 */
	protected function setJsScope(?string $scope = null): void
	{
		$parts = explode(':', $scope ?? (string) $this->getName());
		$parts = array_map(fn(string $part): string => Strings::firstLower($part), $parts);

		$this->template->scope = implode('.', $parts);
	}
}
