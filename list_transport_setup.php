<?php include("auth.php");?>
<?php include("db.php");?>

<style>
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
	<th>ক্রমিক নং</th>				
	<th>কোম্পানীর নাম</th>
	<th>প্রোপাইটরের  নাম</th>
	<th>ঠিকানা </th>
	<th>মোবাইল নং</th>
	<th>বর্তমান ব্যালেন্স</th>
	<th>সময়</th>
	<th>এডিট/ডিলিট</th>
</tr>
</thead>

<tbody>
<?php 
$count = 1;	

$qry = $conn->prepare("SELECT * FROM `transport_setup` ORDER BY `id` DESC");
$qry->execute();

if($qry->rowCount()==0){
	print "<tr> <td colspan=2> No matching records found. </td> </tr>";	
}
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr <?php if(!empty($_GET['profile_id']) && $_GET['profile_id']==$result_product['id']){?> class="success" <?php } ?>>

	<td><?php print $count++; ?></td>
	<td class="center"><?php print $result_product['company_name']; ?></td>
	<td class="center"><?php print $result_product['proprietor_name']; ?></td>
	<td class="center"><?php print $result_product['address']; ?></td>
	<td class="center"><?php print $result_product['mobile_no']; ?></td>
	<td class="center"><?php print $result_product['balance']; ?></td>
	<td class="center"><?php print date("d-m-Y",strtotime($result_product['date'])); ?> @ <?php print $result_product['time']; ?></td>

	<td class="center">
	<?php if($fetch_operator['can_edit']=='1'){ ?>	
		<a class="btn btn-primary btn-xs" href="transport_setup.php?profile_id=<?php print $result_product['id']; ?>&q=update">
			<i class="fa fa-external-link-square"></i>  
		</a>&nbsp; &nbsp; &nbsp; &nbsp;
	<?php } ?>
	<?php if($fetch_operator['can_delete']=='1'){ ?>
			<a class="btn btn-danger btn-xs"  href="javascript:delete_trasport_cart('<?php print $result_product['id']; ?>','<?php print $result_product['company_name']; ?>');">
				<i class="fa fa-trash"></i> 
			</a>
	<?php } ?>	
	</td>
</tr>

<?php } //WHILE ?>

</tbody> 
</table>