<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of ModuledPage for BASE3 Framework.
 *
 * ModuledPage composes BASE3 web pages from reusable page modules.
 * It combines module content using framework display and view contracts.
 * Page composition remains independent of individual host applications.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de/v/moduledpage
 * https://github.com/ddbase3/ModuledPage
 **********************************************************************/

namespace Base3\ModuledPage\Route;

use Base3\CoreFoundation\Route\Api\IRoute;
use Base3\CoreFoundation\Api\IClassMap;
use Base3\CoreFoundation\Page\Api\IPageCatchall;

final class ModuledPageRoute implements IRoute {

	public function __construct(private IClassMap $classmap) {}

	public function match(string $path): ?array {
		$path = explode('?', $path, 2)[0];
		$path = ltrim($path, '/');

		if ($path === '' || $path === 'index.php') {
			return ['name' => 'index'];
		}

		if (preg_match('#^(?P<data>[a-z]{2})/(?P<name>[^/\.]+)\.(php|html|json|xml|help)$#i', $path, $m)) {
			return ['data' => $m['data'], 'name' => $m['name']];
		}

		if (preg_match('#^(?P<name>[^/\.]+)\.(php|html|json|xml|help)$#i', $path, $m)) {
			return ['name' => $m['name']];
		}

		return null;
	}

	public function dispatch(array $match): string {
		$name = $match['name'];
		$data = $match['data'] ?? '';

		$_GET['name'] = $name;
		$_REQUEST['name'] = $name;

		if ($data !== '') {
			$_GET['data'] = $data;
			$_REQUEST['data'] = $data;
		}

		$instances = $this->classmap->getInstancesByInterface(IPageCatchall::class);
		$instance = reset($instances);

		if (!is_object($instance)) {
			if (!headers_sent()) {
				header('HTTP/1.0 404 Not Found');
			}
			return "404 Not Found\n";
		}

		if (!headers_sent()) {
			header('Content-Type: text/html; charset=utf-8');
		}
		return (string)$instance->getOutput('html');
	}
}
