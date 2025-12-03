<?php
// Function to sanitize values received from the form. Prevents SQL injection
function clean($str) {
	$str = @trim($str);
	return addslashes(htmlentities(htmlspecialchars(strip_tags($str))));
}
?>