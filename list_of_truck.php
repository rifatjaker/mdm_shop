<?php include("auth.php");?>
<?php include("db.php");?>

<style>
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
	<th class="text-center">ক্রমিক নং</th>				
	<th class="text-center">ভেহিক্যাল নং </th>
	<th class="text-center">এডিট/ডিলিট</th>
</tr>
</thead>

<tbody>
<?php 
$count = 1;	

$qry = $conn->prepare("SELECT * FROM `truck_list` ORDER BY `id` ASC");
$qry->execute();

if($qry->rowCount()==0){
	print "<tr> <td colspan=2> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr <?php if(!empty($_GET['profile_id']) && $_GET['profile_id']==$result_product['id']){?> class="success" <?php } ?>>

	<td><?php print $count++; ?></td>
	<td><?php print $result_product['name']; ?> / <?php print $result_product['driver_name']; ?></td>
	
	<td class="text-center">
	<?php if($fetch_operator['can_edit']=='1'){ ?>	
		<a class="btn btn-primary btn-xs" href="vehicle_setup.php?profile_id=<?php print $result_product['id']; ?>&q=update">
			<i class="fa fa-external-link-square"></i>  
		</a> &nbsp; &nbsp; &nbsp; &nbsp;
	<?php } ?>
	<?php if($fetch_operator['can_delete']=='1'){ ?>
			<a class="btn btn-danger btn-xs"  href="javascript:delete_vehicle_cart('<?php print $result_product['id']; ?>','<?php print $result_product['name']; ?>');">
				<i class="fa fa-trash"></i> 
			</a>
	<?php } ?>	
	</td>
</tr>
<?php } //WHILE ?>

</tbody> 
</table>