<?php
include("db.php");
include("clean.php");

// auto search
if(!empty($_GET['odc_via'])){
	
	// query
	$json = [];
	$sql = $conn->prepare("SELECT marfot AS via FROM `o_joma` WHERE marfot LIKE '%".clean($_GET['odc_via'])."%' GROUP BY marfot ORDER BY marfot ASC LIMIT 10 ");
	$sql->execute();
	$fetch_list = $sql->fetchAll(PDO::FETCH_ASSOC);
	foreach($fetch_list AS $row){
		$json[] = $row['via'];
	}
	echo json_encode($json);


}else if(!empty($_GET['odc_re'])){
	
	// query
	$json = [];
	$sql = $conn->prepare("SELECT reason AS particular FROM `o_joma` WHERE reason LIKE '%".clean($_GET['odc_re'])."%' GROUP BY reason ORDER BY reason ASC LIMIT 10 ");
	$sql->execute();
	$fetch_list = $sql->fetchAll(PDO::FETCH_ASSOC);
	foreach($fetch_list AS $row){
		$json[] = $row['particular'];
	}
	echo json_encode($json);


}else if(!empty($_GET['acr_particular'])){
	
	// query
	$json = [];
	$sql = $conn->prepare("SELECT particular FROM `advance_cheque_receive` WHERE particular LIKE '%".clean($_GET['acr_particular'])."%' GROUP BY particular ORDER BY particular ASC LIMIT 10 ");
	$sql->execute();
	$fetch_list = $sql->fetchAll(PDO::FETCH_ASSOC);
	foreach($fetch_list AS $row){
		$json[] = $row['particular'];
	}
	echo json_encode($json);


}
?>