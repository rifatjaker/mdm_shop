<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<html>
<head>
<meta charset="UTF-8">
<title> গোডাউন ট্রান্সফার রিপোর্ট  </title>
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

<style>
.table{
font-family:verdana;
font-size:14px;
}
#table{
	border-color:black;
}
#table tr td{
	border-color:black;
}
#table tr th{
	border-color:black;
}
@media print {
thead {display: table-header-group;}
.no-print{display: none !important; height: 0;}
a[href]:after {
    content: none !important;
  }
}
</style>

</head>

<body>
<div class="container">

<?php 
if(!empty($_GET['godown']) && !empty($_GET['product_id']) && !empty($_GET['date']) && !empty($_GET['to']) && !empty($_GET['report_type']) && $_GET['report_type']=='গোডাউন ইন'){ 

$date_from = date_format(date_create("$_GET[date]"),"Y-m-d");
$date_to = date_format(date_create("$_GET[to]"),"Y-m-d");

$qry = $conn->prepare("SELECT `product_name` FROM `product_setup` WHERE `id`= '".$_GET['product_id']."' ");
$qry->execute();
$result_product = $qry->fetch(PDO::FETCH_ASSOC);
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;">  গোডাউন ট্রান্সফার রিপোর্ট  (গোডাউন ইন) </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($_GET['date'])); ?> To: <?php print date("d-M-Y",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> পণ্যের নাম : 
	<?php 
	if(!empty($result_product['product_name'])){ 
		   print $result_product['product_name']; 
	}else{ 
		print "All"; 
	} 
	?>
	# গোডাউনে নাম : 
	<?php 
	if(!empty($_GET['godown']) && $_GET['godown'] <> 'all'){ 
		   print $_GET['godown'];
	}else{ 
		print "All";
	} 
	?>
	</th>
</tr>
</table>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<thead>
<tr>
	<th>SL</th>
	<th>তারিখ</th>
	<th>গোডাউনে নাম (হইতে)</th>
	<th>গোডাউনে নাম (পর্যন্ত)</th>
	<th>পণ্যের নাম</th>
	<th>মোট সংখ্যা</th>
	<th>ওজন (কেজি)</th>
</tr>
</thead>
<tbody>
<?php 
$count =1;
$total_quantity = 0;
$total_weight = 0;

if($_GET['godown'] <> 'all' && $_GET['product_id'] <> 'All'){
	
	$godown_c = "`godown2` = '".$_GET['godown']."'";
	$product_c = "`product_id` = '".$_GET['product_id']."'";	
	
}else if($_GET['godown'] <> 'all' && $_GET['product_id'] == 'All'){
	
	$godown_c = "`godown2` = '".$_GET['godown']."'";
	$product_c = "`product_id` <> ''";	
	
}else if($_GET['godown'] == 'all' && $_GET['product_id'] <> 'All'){
	
	$godown_c = "`godown2` <> ''";
	$product_c = "`product_id` = '".$_GET['product_id']."'";
	
}else if($_GET['godown'] == 'all' && $_GET['product_id'] == 'All'){ 

	$godown_c = "`godown2` <> ''";
	$product_c = "`product_id` <> ''";
}	

// query start
$qry = $conn->prepare("SELECT 

	A.*,
	B.`product_name`

FROM `godown_to_godown_transfer` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
WHERE A.`date` BETWEEN '".$date_from."' AND '".$date_to."' AND A.$product_c AND A.$godown_c 
ORDER BY A.`date` ASC");
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=7> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr>
	<td><?php print $count++; ?></td>
	<td style="text-align:left;"> <?php print date("d-m-Y",strtotime($result_product['date'])); ?> </td>
	<td style="center"><?php print $result_product['godown']; ?></td>
	<td style="center"><?php print $result_product['godown2']; ?></td>
	<td style="center"><?php print $result_product['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>	
	<td style="text-align:right;"><?php print number_format($result_product['weight'],2,'.',''); ?></td>	
</tr>

<?php 
$total_quantity += $result_product['quantity']; 
$total_weight += $result_product['weight']; 

} // WHILE 
?>

<tr>
	<th colspan="5">TOTAL</th>				
	<th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_weight,2,'.',''); ?> </th>
</tr>
</tbody>
</table> 

<?php } ?>


<?php 
if(!empty($_GET['godown']) && !empty($_GET['product_id']) && !empty($_GET['date']) && !empty($_GET['to']) && !empty($_GET['report_type']) && $_GET['report_type']=='গোডাউন আউট'){ 

$date_from = date_format(date_create("$_GET[date]"),"Y-m-d");
$date_to = date_format(date_create("$_GET[to]"),"Y-m-d");

$qry = $conn->prepare("SELECT `product_name` FROM `product_setup` WHERE `id`= '".$_GET['product_id']."' ");
$qry->execute();
$result_product = $qry->fetch(PDO::FETCH_ASSOC);
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:18px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"><?php print $c_address; ?></th>
</tr>		

<tr>
	<th style="text-align:center; font-size:18px;">  গোডাউন ট্রান্সফার রিপোর্ট  (গোডাউন আউট) </th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> Date: <?php print date("d-M-Y",strtotime($_GET['date'])); ?> To: <?php print date("d-M-Y",strtotime($_GET['to'])); ?></th>
</tr>

<tr>
	<th align="center" style="font-size:14px;"> পণ্যের নাম : 
	<?php 
	if(!empty($result_product['product_name'])){ 
		   print $result_product['product_name']; 
	}else{ 
		print "All"; 
	} 
	?>
	# গোডাউনে নাম : 
	<?php 
	if(!empty($_GET['godown']) && $_GET['godown'] <> 'all'){ 
		   print $_GET['godown'];
	}else{ 
		print "All";
	} 
	?>
	</th>
</tr>
</table>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<thead>
<tr>
	<th>SL</th>
	<th>তারিখ</th>
	<th>গোডাউনে নাম (হইতে)</th>
	<th>গোডাউনে নাম (পর্যন্ত)</th>
	<th>পণ্যের নাম</th>
	<th>মোট সংখ্যা</th>
	<th>ওজন (কেজি)</th>
</tr>
</thead>
<tbody>
<?php 
$count =1;
$total_quantity = 0;
$total_weight = 0;

if($_GET['godown'] <> 'all' && $_GET['product_id'] <> 'All'){
	
	$godown_c = "`godown` = '".$_GET['godown']."'";
	$product_c = "`product_id` = '".$_GET['product_id']."'";	
	
}else if($_GET['godown'] <> 'all' && $_GET['product_id'] == 'All'){
	
	$godown_c = "`godown` = '".$_GET['godown']."'";
	$product_c = "`product_id` <> ''";	
	
}else if($_GET['godown'] == 'all' && $_GET['product_id'] <> 'All'){
	
	$godown_c = "`godown` <> ''";
	$product_c = "`product_id` = '".$_GET['product_id']."'";
	
}else if($_GET['godown'] == 'all' && $_GET['product_id'] == 'All'){ 

	$godown_c = "`godown` <> ''";
	$product_c = "`product_id` <> ''";
}	

// query start
$qry = $conn->prepare("SELECT 

	A.*,
	B.`product_name`

FROM `godown_to_godown_transfer` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
WHERE A.`date` BETWEEN '".$date_from."' AND '".$date_to."' AND A.$product_c AND A.$godown_c 
ORDER BY A.`date` ASC");
$qry->execute();
if($qry->rowCount()==0){
	print "<tr> <td colspan=7> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr>
	<td><?php print $count++; ?></td>
	<td style="text-align:left;"> <?php print date("d-m-Y",strtotime($result_product['date'])); ?> </td>
	<td style="center"><?php print $result_product['godown']; ?></td>
	<td style="center"><?php print $result_product['godown2']; ?></td>
	<td style="center"><?php print $result_product['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($result_product['quantity'],2,'.',''); ?></td>	
	<td style="text-align:right;"><?php print number_format($result_product['weight'],2,'.',''); ?></td>	
</tr>

<?php 
$total_quantity += $result_product['quantity']; 
$total_weight += $result_product['weight']; 

} // WHILE 
?>

<tr>
	<th colspan="5">TOTAL</th>				
	<th style="text-align:right;"><?php print number_format($total_quantity,2,'.',''); ?> </th>
	<th style="text-align:right;"><?php print number_format($total_weight,2,'.',''); ?> </th>
</tr>
</tbody>
</table> 

<?php } ?>

</body>
</html>