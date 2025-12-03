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
	<th>ক্রমিক নং</th>				  
	<th>পণ্যের নাম</th>
	<th>প্রতি ব্যাগ কেজি</th>
	<th>পণ্যের ধরন</th>
	<th>অন্যান্য খাতের নাম</th>
	<th>এডিট/ডিলিট</th>
</tr>
</thead>

<tbody>
<?php 
$count = 1;	

// query
$qry = $conn->prepare("SELECT product_setup.*, other_co_in_setup.c_name FROM `product_setup` LEFT JOIN other_co_in_setup ON (product_setup.other_ledger_id = other_co_in_setup.id) ORDER BY `product_type` ASC, `product_name` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr <?php if(!empty($_GET['profile_id']) && $_GET['profile_id']==$result_product['id']){ ?> class="success" <?php } ?>>

	<td class="text-center"><?php print $count++; ?></td>
	<td class="text-left"><?php print $result_product['product_name']; ?></td>
	<td class="text-center"><?php print number_format($result_product['per_bag'],2,'.',''); ?></td>
	<td class="text-center"><?php print $result_product['product_type']; ?></td>
	<td class="text-left"><?php print $result_product['c_name']; ?></td>

	<td class="text-center">
	<?php if($fetch_operator['can_edit']=='1'){ ?>	
		<a class="btn btn-primary btn-xs" href="product_setup.php?profile_id=<?php print $result_product['id']; ?>&q=update">
			<i class="fa fa-external-link-square"></i>  
		</a> &nbsp; &nbsp; &nbsp; &nbsp;
	<?php } ?>

	<?php if($fetch_operator['can_delete']=='1'){ ?>
		<a class="btn btn-danger btn-xs" href="javascript:delete_product_cart('<?php print $result_product['id']; ?>','<?php print $result_product['product_name']; ?>');">
			<i class="fa fa-trash"></i> 
		</a>
	<?php } ?>	
	</td>
</tr>
<?php } //WHILE ?>
</tbody> 
</table>