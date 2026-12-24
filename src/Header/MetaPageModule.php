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

namespace Base3\ModuledPage\Header;

use Base3\ModuledPage\Page\AbstractModuleHeader;

class MetaPageModule extends AbstractModuleHeader {

	public static function getName(): string {
		return "metapagemodule";
	}

	public function getHtml() {
		$elems = array();
		foreach ($this->data as $name => $content) $elems[] = '<meta name="' . $name . '" content="' . $content . '" />';
		return implode("\n", $elems);
	}

	public function getPriority() {
		return 1;
	}
}
