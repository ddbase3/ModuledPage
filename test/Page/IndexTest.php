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

namespace Base3\ModuledPage\Test\Page;

use PHPUnit\Framework\TestCase;
use Base3\ModuledPage\Page\Index;
use ReflectionClass;

class IndexTest extends TestCase {

	public function testGetName(): void {
		$this->assertSame('index', Index::getName());
	}

	public function testGetUrl(): void {
		// Create instance without calling parent constructor (requires dependencies)
		$ref = new ReflectionClass(Index::class);
		$index = $ref->newInstanceWithoutConstructor();

		$this->assertSame('./', $index->getUrl());
	}
}
