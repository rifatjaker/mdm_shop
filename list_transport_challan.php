<?php include("auth.php"); ?>
<?php include("db.php"); ?>

<style type="text/css">
a{
text-decoration:none;
}
#example2 tr td { border:1px solid #CCCCCC; !important; }
#example2 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example2" class="table table-bordered table-striped">
<thead>
<tr>
	<th style="text-align:center;">SL</th>	
	<th style="text-align:center;">মহাজনের চালান</th>
	<th style="text-align:center;">মহাজনের নাম</th>
	<th style="text-align:center;">ট্রান্সপোর্ট নাম</th>
	<th style="text-align:center;">পণ্যের নাম </th>
	<th style="text-align:center;">সংখ্যা</th>
	<th style="text-align:center;">ওজন</th>
	<th style="text-align:center;">তারিখ</th>
	<th style="text-align:center;">এডিট/ডিলিট</th>
</tr>
</thead>

<tbody>	
<?php 
$count = 1;	
if(!empty($_GET['previous_challan'])){ 

	$qry = $conn->prepare("SELECT C.`company_name`, D.`name` AS `supplier_name`, B.`product_name`, A.* FROM `transport_challan` A 
	LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
	LEFT JOIN `transport_setup` C ON (A.`transport_id` = C.`id`) 
	LEFT JOIN `supplier_setup` D ON (A.`supplier_id` = D.`id`)             
	WHERE A.`challan_no` = '".$_GET['previous_challan']."' ORDER BY B.`product_name`, C.`company_name` ASC");

}else{

	$qry = $conn->prepare("SELECT C.`company_name`, D.`name` AS `supplier_name`, B.`product_name`, A.* FROM `transport_challan` A 
	LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
	LEFT JOIN `transport_setup` C ON (A.`transport_id` = C.`id`) 
	LEFT JOIN `supplier_setup` D ON (A.`supplier_id` = D.`id`)             
	WHERE A.`operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND A.`challan_no` = '0' ORDER BY B.`product_name`, C.`company_name` ASC");
}

$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result){ 
?>

<tr <?php if(!empty($_GET['id']) && $_GET['id']==$result['id']){?> class="success" <?php } ?>>

	<td><?php print $count++; ?></td>
	<td class="center"><?php print $result['order_challan']; ?></td>
	<td class="center"><?php print $result['supplier_name']; ?></td>
	<td class="center"><?php print $result['company_name']; ?></td>
	<td style="text-align:left;"><?php print $result['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($result['quantity'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result['weight'],2,'.',''); ?></td>
	<td class="center"><?php print date("d-m-Y",strtotime($result['date'])); ?></td>           
	
	<td class="center">
	<?php 
	if($fetch_operator['can_edit']=='1'){ 
	?>
			<a class="btn btn-success btn-xs"  href="transport_challan.php?id=<?php print $result['id']; ?>&previous_challan=<?php if(!empty($_GET['previous_challan'])){ print $_GET['previous_challan']; } ?>">
				<i class="fa fa-edit"></i> 
			</a>
	<?php 
	} 
	?>
	&nbsp; &nbsp;
	<?php 
	if($fetch_operator['can_delete']=='1'){ 
	?>
			<a class="btn btn-danger btn-xs"  href="javascript:delete_transport_cart('<?php print $result['id']; ?>','<?php print $result['company_name']; ?> - <?php print $result['quantity']; ?>','<?php if(!empty($_GET['previous_challan'])){ print $_GET['previous_challan']; } ?>','<?php print $result['order_challan']; ?>');">
				<i class="fa fa-trash-o"></i> 
			</a>
	<?php 
	} 
	?>	
	</td>
</tr>
	
<?php 
	$cur_supplier_id = $result['supplier_id'];
} //WHILE

// set supplier session
if(!empty($_GET['previous_challan'])){
	unset($_SESSION['supplier_id']);
}else{
	if($qry->rowCount() > 0){
		print $_SESSION['supplier_id'] = $cur_supplier_id;	
	}else{
		unset($_SESSION['supplier_id']);
	}	
}
//end
?>

</tbody> 
</table>