<?php
include('auth.php');
include('db.php');
include("clean.php"); 

if(!empty($_POST["product_id"]) && !empty($_POST["quantity"]) && !empty($_POST["weight"]) && !empty($_POST["crashing_date"])){

$godown = clean($_POST['godown']);
$product_id = clean($_POST['product_id']);
$quantity = clean($_POST['quantity']);
$weight = clean($_POST['weight']);
$o_cost_id = clean($_POST['o_cost_id']);
$labour_cost = clean($_POST['labour_cost']);
$other_cost = clean($_POST['other_cost']);
$particular = clean($_POST['particular']);
$date = date_create("$_POST[crashing_date]");
$crashing_date = date_format($date,"Y-m-d");

if(empty($_POST["pre_id"])){

	$sql = $conn->exec("INSERT INTO `crashing_out` 
	(
		`id`,
		`godown`,
		`product_id`, 
		`quantity`, 
		`weight`,
		`o_cost_id`,
		`labour_cost`,
		`other_cost`,
		`particular`,
		`date`, 
		`time`, 
		`operator`
	)
	VALUES
	(
		'0',
		'".$godown."',
		'".$product_id."', 
		'".$quantity."', 
		'".$weight."',
		'".$o_cost_id."',
		'".$labour_cost."',
		'".$other_cost."',
		'".$particular."',
		'".$crashing_date."',  
		'".date("h:i:s a")."', 
		'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
	)");
	$craushing_id = $conn->lastInsertId();
		
	if($sql){
		
		## insert into other cost - LABOUR
		if($labour_cost <> '0'){
			$sql = $conn->exec("INSERT INTO `o_joma` 
			(
				`id`,
				`sub_id`,
				`ot_khoroj`, 
				`marfot`, 
				`reason`,
				`poster`,
				`o_status`,
				`eng_date`,
				`o_time`, 
				`on_way`, 
				`permission`
			)
			VALUES
			(
				'0',
				'".$o_cost_id."',
				'".$labour_cost."', 
				'ক্র্যাশিং খরচ', 
				'ক্র্যাশিং',
				'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
				'prodan',
				'".$crashing_date."',  
				'".date("h:i:s a")."',  
				'active', 
				'".$craushing_id."'
			)");
		}
		
		## insert into other cost - OTHER
		if($other_cost <> '0'){	
			$sql = $conn->exec("INSERT INTO `o_joma` 
			(
				`id`,
				`sub_id`,
				`ot_khoroj`, 
				`marfot`, 
				`reason`,
				`poster`,
				`o_status`,
				`eng_date`,
				`o_time`, 
				`on_way`, 
				`permission`
			)
			VALUES
			(
				'0',
				'72',
				'".$other_cost."', 
				'ক্র্যাশিং খরচ', 
				'ক্র্যাশিং',
				'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
				'prodan',
				'".$crashing_date."',  
				'".date("h:i:s a")."',  
				'active', 
				'".$craushing_id."'
			)");
			## end
		}	
		
		print 1;
	}else{
		echo "Save Failed";
	}  

##############
## update data	
##############
	
}else{
	
		$qry = $conn->prepare("UPDATE `crashing_out` 
			SET 
				`godown` = '".$godown."', 
				`product_id` = '".$product_id."', 
				`quantity` = '".$quantity."', 
				`weight` = '".$weight."',
				`o_cost_id` = '".$o_cost_id."',
				`labour_cost` = '".$labour_cost."',
				`other_cost` = '".$other_cost."',
				`particular` = '".$particular."',
				`date` = '".$crashing_date."' 
				
			WHERE `id` = '".$_POST["pre_id"]."' ");
		$qry->execute();

	if($qry){
		
		## update into other cost - LABOUR
		$sql = $conn->prepare("UPDATE `o_joma` 
			SET
				`sub_id` = '".$o_cost_id."',
				`ot_khoroj` = '".$labour_cost."',
				`eng_date` = '".$crashing_date."',  
				`o_time` = '".date("h:i:s a")."'
				
			WHERE `permission` = '".$_POST["pre_id"]."' AND `sub_id` NOT IN ('72') ");	
		$sql->execute();
			
		## update into other cost - OTHER
		$sql_other = $conn->prepare("UPDATE `o_joma` 
			SET
				`ot_khoroj` = '".$other_cost."',
				`eng_date` = '".$crashing_date."',  
				`o_time` = '".date("h:i:s a")."'
				
			WHERE `permission` = '".$_POST["pre_id"]."' AND `sub_id` IN ('72') ");
		$sql_other->execute();	
		## end
		
		print 2;
	}else{
		echo "Save Failed";
	} 
	
}
## end update

} // END


## DELETE CRAT
if(!empty($_POST['delete_id'])){
	
	$qry = $conn->prepare("DELETE FROM `crashing_out` WHERE `id` = '".$_POST['delete_id']."' ");
	$qry->execute();

if($qry){
	
	## other cost - labour and other
	$qry = $conn->prepare("DELETE FROM `o_joma` WHERE `permission` = '".$_POST['delete_id']."' AND `permission` <> '' ");
	$qry->execute();
	
	print 5;	
	
}else{
	print "Error !! Save Failed";
}

exit(); 
}	
## END DELETE CART
?>