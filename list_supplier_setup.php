<?php include ("auth.php"); ?>
<?php include ("db.php"); ?>

<style>
#example2 tr td { border:1px solid #CCCCCC; !important; }
#example2 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example2" class="table table-bordered table-striped">
<thead>
<tr>
	<th style="text-align:center;">SL</th>				
	<th style="text-align:center;">মহাজনের নাম</th>
	<th style="text-align:center;">ট্রান্সপোর্টের নাম</th>
	<th style="text-align:center;">পণ্যের নাম </th>
	<th style="text-align:center;">মার্কা</th>
	<th style="text-align:center;">সংখ্যা</th>
	<th style="text-align:center;">ওজন</th>
	<th style="text-align:center;">মূল্য/দর </th>
	<th style="text-align:center;">মোট  টাকা</th>
	<th style="text-align:center;">তারিখ</th>
	<th style="text-align:center;">পেমেন্ট সময়</th>
	<th style="text-align:center;">এডিট/ডিলিট</th>
</tr>
</thead>

<tbody>
<?php 
$count = 1;	

if(!empty($_GET['previous_challan'])){ 

	$qry = $conn->prepare("SELECT A.*, C.`name`, B.`product_name`, D.`company_name` 
	FROM `supplier_challan` A 
	LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
	LEFT JOIN `supplier_setup` C ON (A.`supplier_id` = C.`id`) 
	LEFT JOIN `transport_setup` D ON (A.`transport_id` = D.`id`) 
	WHERE A.`challan_no` = '".$_GET['previous_challan']."' ORDER BY B.`product_name`, C.`name` ASC");

}else{
	
	$qry = $conn->prepare("SELECT A.*, C.`name`, B.`product_name`, D.`company_name`
	FROM `supplier_challan` A 
	LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
	LEFT JOIN `supplier_setup` C ON (A.`supplier_id` = C.`id`) 
	LEFT JOIN `transport_setup` D ON (A.`transport_id` = D.`id`) 
	WHERE A.`operator` = '".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."' AND A.`challan_no` = '0' ORDER BY B.`product_name`, C.`name` ASC");
}

$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result){ 

if(!empty($_GET['previous_challan'])){ 
	$_SESSION['supplier_id'] = '';
}else{
	$_SESSION['supplier_id'] = $result['supplier_id'];
}	
?>

<tr <?php if(!empty($_GET['id']) && $_GET['id']==$result['id']){ ?> class="success" <?php } ?>>

	<td><?php print $count++; ?></td>
	<td class="center"><?php print $result['name']; ?></td>
	<td class="center"><?php print $result['company_name']; ?></td>
	<td class="center"><?php print $result['product_name']; ?></td>
	<td class="center"><?php print $result['brand']; ?></td>
	<td style="text-align:right;"><?php print number_format($result['bag'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result['weight'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result['price'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($result['total_price'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print date("d-m-Y",strtotime($result['date'])); ?></td>
	<td class="center"><?php print $result['particular']; ?></td>
	<td class="center">
	<?php if($fetch_operator['can_edit']=='1'){ ?>
			<a class="btn btn-success btn-xs" href="supplier_challan.php?id=<?php print $result['id']; ?>&previous_challan=<?php if(!empty($_GET['previous_challan'])){ print $_GET['previous_challan']; } ?>">
				<i class="fa fa-edit"></i> 
			</a>
	<?php } ?>
	&nbsp; &nbsp;
	<?php if($fetch_operator['can_delete']=='1'){ ?>
			<a class="btn btn-danger btn-xs"  href="javascript:delete_supplier_cart('<?php print $result['id']; ?>','<?php print $result['name']; ?>','<?php if(!empty($_GET['previous_challan'])){ print $_GET['previous_challan']; } ?>');">
				<i class="fa fa-trash-o"></i> 
			</a>
	<?php } ?>	
	</td>
</tr>			
	
<?php } //WHILE ?>
	
</tbody> 
</table>