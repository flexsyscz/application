<?php declare(strict_types=1);

namespace Flexsyscz\Application\UI\Accessory;

use Flexsyscz\Application\Exceptions\AssetNotFoundException;
use Flexsyscz\Application\Exceptions\FileNotFoundException;
use Flexsyscz\FileSystem\Directories\AssetsDirectory;
use Flexsyscz\FileSystem\Directories\DataDirectory;
use Flexsyscz\FileSystem\Directories\Directory;
use Latte\Extension;
use Nette\Http\Request;
use Nette\Utils\FileSystem;


/**
 * Latte filter humanFileSize and functions asset() and data() returning absolute URLs with a hash of the file content.
 */
class LatteExtension extends Extension
{
	public function __construct(
		private readonly Request $httpRequest,
		private readonly AssetsDirectory $assetsDirectory,
		private readonly DataDirectory $dataDirectory,
	) {
	}


	public function getFilters(): array
	{
		return [
			'humanFileSize' => $this->filterHumanFileSize(...),
		];
	}


	public function getFunctions(): array
	{
		return [
			'asset' => $this->asset(...),
			'data' => $this->data(...),
		];
	}


	public function filterHumanFileSize(int $size, int $precision = 2): string
	{
		$units = ['B', 'KB', 'MB', 'GB', 'TB'];

		$bytes = max($size, 0);
		$pow = (int) min(floor(($bytes ? log($bytes) : 0) / log(1024)), count($units) - 1);

		return round($bytes / 1024 ** $pow, $precision) . $units[$pow];
	}


	/**
	 * @throws AssetNotFoundException
	 */
	public function asset(string $path): string
	{
		if (!$this->assetsDirectory->exists($path)) {
			throw new AssetNotFoundException(sprintf("Asset '%s' not found.", $path));
		}

		return $this->getUrl($this->assetsDirectory, $path);
	}


	/**
	 * @throws FileNotFoundException
	 */
	public function data(string $path): string
	{
		if (!$this->dataDirectory->exists($path)) {
			throw new FileNotFoundException(sprintf("File '%s' not found.", $path));
		}

		return $this->getUrl($this->dataDirectory, $path);
	}


	private function getUrl(Directory $directory, string $path): string
	{
		$hash = hash_file('sha256', FileSystem::normalizePath($directory->getAbsolutePath($path)));

		$path = str_replace('\\', '/', FileSystem::normalizePath($directory->getRelativePath($path)));
		$basePath = $this->httpRequest->getUrl()->getBasePath();
		$httpRelativePath = sprintf('%s/%s?hash=%s', $basePath === '/' ? '' : $basePath, $path, $hash);

		return $this->httpRequest->getUrl()->getHostUrl() . preg_replace('#/+#', '/', $httpRelativePath);
	}
}
