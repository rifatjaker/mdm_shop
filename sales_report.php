<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<html>
<head>
<meta charset="UTF-8">
<title> বিক্রয় পণ্য রিপোর্ট  </title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="icon" type="image/png" href="favicon.ico"/>
<style>
body{
	margin:10px;
}	
.table{
padding: 2px;
font-family:verdana;
font-size:12px;
}
#table{
	border-color:black;
}
#table tr td{
	border-color:black;
	vertical-align: middle;
}
#table tr th{
	border-color:black;
	vertical-align: middle;
}

@media print {
thead { display: table-header-group; }
tfoot { display: table-footer-group; }

.no-print{ display: none !important; height: 0; }
a[href]:after { content: none !important; }
}
</style>

</head>

<body>
<?php 
if(!empty($_GET['date']) && !empty($_GET['to'])){ 

if(!empty($_GET['customer_id'])){
	
	$ex = explode("@",$_GET['customer_id']);
	
	if($ex[1] == 'customer'){
		
		$qry = $conn->prepare("SELECT CONCAT(`name`,', ',`address`,' - ',`mobile_no`) AS `c_name` FROM `customer_setup` WHERE `id` = '".$ex[0]."' ");
		$qry->execute();
		$result_customer = $qry->fetch(PDO::FETCH_ASSOC);
		
	}else{
		
		$qry = $conn->prepare("SELECT CONCAT(`name`,', ',`address`,' - ',`mobile_no`) AS `c_name` FROM `supplier_setup` WHERE `id` = '".$ex[0]."' ");
		$qry->execute();
		$result_customer = $qry->fetch(PDO::FETCH_ASSOC);

	}	
	
}
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;"> বিক্রয় পণ্য রিপোর্ট </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($_GET['date'])); ?> To: <?php print date("d-M-Y",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
   <th align="center" style="font-size:14px;">
   কাস্টমারের নাম : 
   <?php 
   if(!empty($result_customer['c_name'])){ 
		print $result_customer['c_name']; 
	}else{ 
		print " সকল কাস্টমার"; 
	} 
	?>
	</th>
</tr>
</table>


<table id="table" class="table table-hover table-condensed table-striped table-bordered">
		
<thead>
<tr>
  <th style="text-align:center;">SL</th>
  <th style="text-align:center;">তারিখ</th>
  <th style="text-align:center;">চালান নং</th>
  <th style="text-align:center;">কাস্টমারের নাম</th>
  <th style="text-align:center;">পণ্যের বিবরণ</th>
  <th style="text-align:center;">চালান সংখ্যা</th>
  <th style="text-align:center;">চালান ওজন</th>
  <th style="text-align:center;">স্কেল ওজন</th>
  <th style="text-align:center;">ওজন &#177;</th>
  <th style="text-align:center;">মোট টাকা</th>
</tr>
</thead>

<script>
function cash_memo(data){
	// cash memo
	window.open('primary_delivery_challan.php?inv='+data,'Cash memo','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
	// delivery challan
	window.open('primary_delivery_challan2.php?inv='+data,'Delivery Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
	// truck challan
	window.open('primary_delivery_challan3.php?inv='+data,'Truck Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
}	
</script>

<tbody>

<?php 
$count =1;
$total_quantity = 0;
$total_weight = 0;
$total_scale_weight = 0;
$total_difference = 0;
$total_tk = 0;

if(!empty($_GET['customer_id'])){ // For single supplier
	
	$qry = $conn->prepare("SELECT 
	
		A.`buyer_type`, 
		sum(A.`quantity`) AS `quantity`, 
		sum(A.weight) AS weight, 
		A.scale_weight,
		sum(A.`total_value`) AS `total_value`, 
		A.`challan_no`, A.`date`, 
		CONCAT(B.`name`,',',B.`address`) AS `customer`, 
		CONCAT(E.`name`,',',E.`address`) AS `sup_name` 
	
	FROM `info_primery_delivery` A 
	LEFT JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 
	LEFT JOIN `supplier_setup` E ON (A.`customer_id` = E.`id`) 

	WHERE A.`customer_id` = '".$ex[0]."' AND A.`date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND A.`challan_no` <> '0' AND A.`quantity` <> '0' GROUP BY A.`challan_no` 
	ORDER BY A.`date` ASC, A.`challan_no` ASC");
	
}else{ // For All supplier

	$qry = $conn->prepare("SELECT 
	
		A.`buyer_type`, 
		sum(A.`quantity`) AS `quantity`, 
		sum(A.weight) AS weight, 
		A.scale_weight,
		sum(A.`total_value`) AS `total_value`, 
		A.`challan_no`, A.`date`, 
		CONCAT(B.`name`,',',B.`address`) AS `customer`, 
		CONCAT(E.`name`,',',E.`address`) AS `sup_name` 
	
	FROM `info_primery_delivery` A 
	LEFT JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 
	LEFT JOIN `supplier_setup` E ON (A.`customer_id` = E.`id`)

	WHERE A.`date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND A.`challan_no` <> '0' AND A.`quantity` <> '0' 
	GROUP BY A.`challan_no` 
	ORDER BY A.`date` ASC, A.`challan_no` ASC");

}
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=6> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_customer){ 
?>

<tr>
	<td style="text-align:center; vertical-align: middle;"><?php print $count++; ?></td>
	<td style="text-align:left; vertical-align: middle;"> <?php print date("d-m-Y",strtotime($result_customer['date'])); ?> </td>
	<td style="text-align:center; vertical-align: middle;"><a href="javascript:cash_memo('<?php echo $result_customer['challan_no']; ?>');"> <?php echo $result_customer['challan_no']; ?> </a></td>
	
	<td style="text-align:left; vertical-align: middle;">
	<?php 
		if($result_customer['buyer_type'] == 'Customer'){
			echo "<font color=blue><b title=\"কাস্টমার\"> $result_customer[customer] </b></font>"; 
		}else{
			echo "<font color=magenta><b title=\"মহাজন\"> $result_customer[sup_name] </b></font>"; 
		}	
	?>
	</td>
	
	<td align="left">
	<?php 
		$qry_item = $conn->prepare("SELECT A.*, B.`product_name` 
		FROM `info_primery_delivery` A 
		JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
		WHERE A.`challan_no` = '".$result_customer['challan_no']."' ORDER BY A.`id` ASC ");
		$qry_item->execute();
		$fetch_item = $qry_item->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_item AS $fetch_item_re){  
			print "<li>$fetch_item_re[product_name] <b>($fetch_item_re[quantity] <span>&#215;</span>" . number_format($fetch_item_re['price'],2,'.','').")</b> </li>";
		}	
	?> 
	</td>
	
	<td style="text-align:right;"><?php print number_format($result_customer['quantity'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_customer['weight'],2,'.',''); ?></td>
	
	<td style="text-align:right;">
		<input type="number" id="scale_weight<?php print $result_customer['challan_no']; ?>" value="<?php print number_format($result_customer['scale_weight'],2,'.',''); ?>" style="border:0px; width:100px;" onkeyup="fn_scale_weight('<?php print $result_customer['challan_no']; ?>',this.value);" onfocus="this.select()" />
	</td>
	
	<td style="text-align:right;"><?php print $difference = number_format($result_customer['scale_weight'] - $result_customer['weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result_customer['total_value'],2,'.',',') ?></td>		
</tr>

<?php 
	$total_quantity += $result_customer['quantity'];
	$total_weight += $result_customer['weight'];
	$total_scale_weight += $result_customer['scale_weight'];
	$total_difference += $difference;
	$total_tk += $result_customer['total_value']; 

} // WHILE 
?>

<tr>
	  <th colspan="5">TOTAL</th>				
	  <th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($total_weight,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($total_scale_weight,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($total_difference,2,'.',''); ?> </th>
	  <th style="text-align:right;"><?php print number_format($total_tk,2,'.',','); ?> </th>
  </tr>
  
</tbody>
</table> 

<?php 
} 
?>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script>
function fn_scale_weight(challan_no,scale_weight){
	
	//use ajax to run the check
	$.post("page_nav.php", { scale_weight_challan_no: challan_no, scale_weight: scale_weight },
	function(result){
		if(result['msg'] == 1){
			console.log("Scale weight is success !!");
		}else{
			console.log("Scale weight is failed !!");
		}	
	});
}
</script>
</body>
</html>