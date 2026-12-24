<?php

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

?><!doctype html>
<html lang="<?php echo $this->_['language']; ?>">

	<head>
<?php echo $this->_['headhtml']; ?>
	</head>

<?php
	$classes = array();
	if (isset($_REQUEST["embed"])) $classes[] = "embed";
	if (isset($this->_["privacy"]) && $this->_["privacy"] < 10) $classes[] = "noprivacy";
	$classstr = sizeof($classes) ? ' class="' . implode(' ', $classes) . '"' : "";
?>
	<body<?php echo $classstr; ?>>
<?php echo $this->_['bodyhtml']; ?>

<?php echo $this->_['foothtml']; ?>
	</body>

</html>
