<?php
require_once('auth.php');

//Unset the variables stored in session
unset($_SESSION['JTP_USER_SESSION']);

header("location: login.php?notify=logout");
?>