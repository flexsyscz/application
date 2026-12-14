<?php declare(strict_types=1);

namespace Tests\Application\UI;

use Flexsyscz\Application\Exceptions\AssetNotFoundException;
use Flexsyscz\Application\Exceptions\FileNotFoundException;
use Flexsyscz\Application\UI\Accessory\LatteExtension;
use Flexsyscz\FileSystem\Directories\AssetsDirectory;
use Flexsyscz\FileSystem\Directories\DataDirectory;
use Flexsyscz\FileSystem\Directories\DocumentRoot;
use Latte\Engine;
use Latte\Loaders\StringLoader;
use Nette\Http\Request;
use Nette\Http\UrlScript;
use Nette\Utils\FileSystem;
use Tester\Assert;
use Tester\TestCase;

require __DIR__ . '/../../bootstrap.php';


/**
 * @testCase
 */
class LatteExtensionTest extends TestCase
{
	private string $hash;


	public function setUp(): void
	{
		FileSystem::write(TempDir . '/www/assets/css/main.css', 'body {}');
		FileSystem::write(TempDir . '/www/data/report.txt', 'report');
		$this->hash = hash('sha256', 'body {}');
	}


	public function tearDown(): void
	{
		FileSystem::delete(TempDir);
	}


	public function testAsset(): void
	{
		$extension = $this->createExtension('http://example.com/index.php', '/');

		Assert::same('http://example.com/assets/css/main.css?hash=' . $this->hash, $extension->asset('css/main.css'));
	}


	public function testAssetInSubdirectory(): void
	{
		$extension = $this->createExtension('http://example.com/app/index.php', '/app/index.php');

		Assert::same('http://example.com/app/assets/css/main.css?hash=' . $this->hash, $extension->asset('css/main.css'));
	}


	public function testData(): void
	{
		$extension = $this->createExtension('https://example.com:8080/index.php', '/');

		Assert::same(
			'https://example.com:8080/data/report.txt?hash=' . hash('sha256', 'report'),
			$extension->data('report.txt'),
		);
	}


	public function testNotFound(): void
	{
		$extension = $this->createExtension('http://example.com/index.php', '/');

		Assert::exception(
			fn() => $extension->asset('css/missing.css'),
			AssetNotFoundException::class,
			"Asset 'css/missing.css' not found.",
		);
		Assert::exception(fn() => $extension->data('missing.txt'), FileNotFoundException::class, "File 'missing.txt' not found.");
	}


	public function testHumanFileSize(): void
	{
		$extension = $this->createExtension('http://example.com/index.php', '/');

		Assert::same('0B', $extension->filterHumanFileSize(0));
		Assert::same('0B', $extension->filterHumanFileSize(-5));
		Assert::same('1023B', $extension->filterHumanFileSize(1023));
		Assert::same('1KB', $extension->filterHumanFileSize(1024));
		Assert::same('1.5KB', $extension->filterHumanFileSize(1536));
		Assert::same('1.34MB', $extension->filterHumanFileSize(1_400_000));
		Assert::same('1.3MB', $extension->filterHumanFileSize(1_400_000, 1));
		Assert::same('2048TB', $extension->filterHumanFileSize(2 * 1024 ** 5));
	}


	public function testLatte(): void
	{
		$latte = new Engine;
		$latte->setLoader(new StringLoader);
		$latte->addExtension($this->createExtension('http://example.com/index.php', '/'));

		Assert::same(
			'http://example.com/assets/css/main.css?hash=' . $this->hash . ' 1.5KB',
			$latte->renderToString('{asset("css/main.css")} {=1536|humanFileSize}'),
		);
	}


	private function createExtension(string $url, string $scriptPath): LatteExtension
	{
		$documentRoot = new DocumentRoot(TempDir . '/www');

		return new LatteExtension(
			new Request(new UrlScript($url, $scriptPath)),
			new AssetsDirectory(TempDir . '/www/assets', $documentRoot),
			new DataDirectory(TempDir . '/www/data', $documentRoot),
		);
	}
}


(new LatteExtensionTest)->run();
