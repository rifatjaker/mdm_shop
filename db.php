<?php
## FOR OFFLINE
$servername = "localhost";
$username = "maadalmi_root";
$password = "nK!uE)R?6U8b";
$database = "maadalmi_shop";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database;charset=utf8", $username, $password,array(PDO::MYSQL_ATTR_LOCAL_INFILE => true));
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully"; 
    }
catch(PDOException $e)
    {
    echo "Connection failed: " . $e->getMessage();
    }

// USER INFO
if(!empty($_SESSION['MDMSHOP_MILLS_MANAGEMENT'])){
	$query = $conn->prepare("SELECT * FROM `admins` WHERE `id` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'");
	$query->execute();
	$fetch_operator = $query->fetch(PDO::FETCH_ASSOC);
}
	
// COMPANY INFORMATION
$company = "মেসার্স বিলাস চন্দ্র সাহা";
$company2 = "মেসার্স বিলাস চন্দ্র সাহা";
$c_address = "তাকিয়া রোড়, ফেনী";
$c_mobile = "০১৭১১-৪৩৫৫০৩, ০১৮৭২-৬০৫২০৮";
$c_email = "bilashsurjo@gmail.com";
$c_web = "www.bilashsurjo.com";
$currency = "৳";
$mws_define_date = '2011-01-01';
?>