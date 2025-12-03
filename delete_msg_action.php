<?php
$receiver = array("01711435502", "01710267491", "01718005607", "01673351072", "01849943477", "01877774371"); 
$msg = trim($_POST['delete_msg']);

foreach ($receiver as $otp_mobile_no) {
	include("bs4/sms_api.php");
}
?>