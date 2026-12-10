<?php

function CheckMe ($variable) {
	if (is_array($variable)) {
		foreach ($variable AS $k => $v) {
			echo '[' . $k . '] ' . $v . '<br />';
		}
	} else {
		echo '<br />Check: ' . $variable . '<br />';
	}
}


?>