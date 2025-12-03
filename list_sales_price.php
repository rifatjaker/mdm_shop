<?php
include("auth.php");
include("db.php");
?>

<style>
a{
text-decoration:none;
}
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-bordered table-striped">

<thead>
<tr>
	<th>SL</th>				  
	<th>পণ্যের নাম</th>
	<th>মূল্য </th>
	<th>সর্বশেষ আপডেট</th>
	<th> এডিট/ডিলিট</th>
</tr>
</thead>

<tbody>
<?php 
$count = 1;	

$qry = $conn->prepare("SELECT A.*,B.`product_name` 
FROM `sales_price_setup` A 
LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) 
ORDER BY B.`product_name` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr id="tr<?php print $result_product['id']; ?>" <?php if(!empty($_GET['profile_id']) && $_GET['profile_id']==$result_product['id']){?> class="success" <?php } ?>>

	<td><?php print $count++; ?></td>
	<td class="center"><?php print $result_product['product_name']; ?></td>
	<td class="center"><?php print number_format($result_product['price'],2,'.',''); ?></td>
	<td class="center"><?php print date("d-m-Y",strtotime($result_product['date'])); ?> @ <?php print $result_product['time']; ?></td>

	<td class="center">

<?php 
if($fetch_operator['can_edit']=='1'){ 
?>	
	<a class="btn btn-primary btn-xs" href="sales_price_setup.php?profile_id=<?php print $result_product['id']; ?>&q=update">
		<i class="fa fa-edit"></i>  
	</a>&nbsp; &nbsp; &nbsp; &nbsp;
<?php 
	} 
?>

<?php 
if($fetch_operator['can_delete']=='1'){ 
?>
		<a class="btn btn-danger btn-xs" href="javascript:delete_product_cart('<?php print $result_product['id']; ?>','<?php print $result_product['product_name']; ?> - <?php print $result_product['price']; ?>');">
			<i class="fa fa-trash"></i> 
		</a>
<?php 
	} 
?>	
	</td>
</tr>

<?php } //WHILE ?>

</tbody> 
</table>