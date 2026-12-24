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

?>		<section style="margin:0; background-image:url(<?php echo $this->_["image"]; ?>); height:<?php echo $this->_["height"]; ?>; background-attachment:fixed; background-position:center; background-repeat:no-repeat; background-size:cover;">

<?php if (strlen($this->_["content"])) { ?>
			<div class="frame">
<?php echo $this->_["content"]; ?>
			</div>
<?php } ?>

		</section>
