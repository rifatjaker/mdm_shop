<?php include("auth.php"); ?>
<!DOCTYPE html>
<html>
<?php include("db.php"); ?>
<?php include ("header.php") ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
<?php  include("top_header.php") ?>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <?php include("admin_nav.php") ?>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
         <a href="report_supplier_challan.php"><font color="green"><b> মহাজন চালান  রিপোর্ট  </b></font></a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">মহাজন চালান  রিপোর্ট  </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	  
<div class="box">
<!-- /.box-header -->
<div class="box-body">

<div class="row">
<div class="col-md-12">
<div class="table-responsive">	

<style>
#table tr td { border:1px solid #CCCCCC; !important; }
#table tr th { border:1px solid #CCCCCC; !important; }
.table tr th{ font-size:11px; font-family:verdana; font-weight:bold; }
.table tr td{ font-size:12px; font-family:verdana; font-weight:normal; }
</style>

<form  target="blink" action="supplier_challan_report.php" method="GET">
<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>মহাজনের নাম</th>
	<td colspan=3> <select class="form-control input-sm select2" style="width: 100%;" id="supplier_id" name="supplier_id">
	<option value=""> সকল মহাজনের চালান</option>
			
	<?php 
		$qry_supplier = $conn->prepare("SELECT supplier_setup.* FROM `supplier_setup` JOIN supplier_challan ON (supplier_setup.id = supplier_challan.supplier_id) GROUP BY supplier_setup.id ORDER BY supplier_setup.name ASC");
		$qry_supplier->execute();
		$fatch_supplier_list = $qry_supplier->fetchAll(PDO::FETCH_ASSOC);
		foreach($fatch_supplier_list AS $result_supplier){  
		?>
			<option value="<?php print $result_supplier['id']; ?>"> <?php print "$result_supplier[name] - $result_supplier[address]"; ?> </option>
	<?php } ?>

	</select>
	</td>
</tr>

<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date" value="<?php print date("Y-m-d");?>">
	</div></td>

	<th>To</th>
    <td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="to" value="<?php print date("Y-m-d");?>">
	</div></td>
</tr>

<tr>
	<td colspan="4"><input type="submit" name="submit" value="Search" class="btn btn-success"></td>
</tr>

</tbody>
</table>
</form>	

</div>

<!-- /.col -->
</div>
 <!-- /.row -->
</div>  


<div class="row">
<div class="col-md-12">

<h4>
	<font color="red"><b> মহাজনের বার্ষিক ক্রয় রিপোর্ট </b></font>
</h4>

<div class="table-responsive">	

<style>
#table tr td { border:1px solid #CCCCCC; !important; }
#table tr th { border:1px solid #CCCCCC; !important; }
.table tr th{ font-size:11px; font-family:verdana; font-weight:bold; }
.table tr td{ font-size:12px; font-family:verdana; font-weight:normal; }
</style>

<form  target="blink" action="supplier_purchase_report.php" method="GET">
<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>মহাজনের নাম</th>
	<td><select class="form-control input-sm select2" style="width: 100%;" id="supplier_id" name="supplier_id">
			<option value=""> সকল মহাজন</option>
			
	<?php 
		$qry_supplier = $conn->prepare("SELECT supplier_setup.* FROM `supplier_setup` JOIN supplier_challan ON (supplier_setup.id = supplier_challan.supplier_id) GROUP BY supplier_setup.id ORDER BY supplier_setup.name ASC");
		$qry_supplier->execute();
		$fatch_supplier_list = $qry_supplier->fetchAll(PDO::FETCH_ASSOC);
		foreach($fatch_supplier_list AS $result_supplier){  
		?>
			<option value="<?php print $result_supplier['id']; ?>"> <?php print "$result_supplier[name] - $result_supplier[address]"; ?> </option>
	<?php } ?>

		</select>
	</td>
	
	<th>পণ্যের  নাম</th>
	<td><select class="form-control input-sm select2" style="width: 100%;" id="product_id" name="product_id">
			<option value=""> সকল পণ্য</option>
			
	<?php 
		$sql = $conn->prepare("SELECT product_setup.* FROM `product_setup` JOIN supplier_challan ON (product_setup.id = supplier_challan.product_id) GROUP BY product_setup.id ORDER BY product_setup.product_name ASC");
		$sql->execute();
		$fatch_p_list = $sql->fetchAll(PDO::FETCH_ASSOC);
		foreach($fatch_p_list AS $result_p){  
		?>
			<option value="<?php print $result_p['id']; ?>"> <?php print "$result_p[product_name]"; ?> </option>
	<?php } ?>
		</select>
	</td>
</tr>

<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date" value="<?php print date("Y-m-d");?>">
	</div></td>

	<th>To</th>
    <td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="to" value="<?php print date("Y-m-d");?>">
	</div></td>
</tr>

<tr>
	<td colspan="4"><input type="submit" name="submit" value="Search" class="btn btn-success"></td>
</tr>

</tbody>
</table>
</form>	

</div>

<!-- /.col -->
</div>
 <!-- /.row -->
</div>

<div class="row">
<div class="col-md-12">
<div class="table-responsive">	

<h4>
	<font color="red"><b> মহাজন চালান এডিট / ডিলিট </b></font>
</h4>

<form action="report_supplier_challan.php" method="GET">

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date_from" value="<?php if(!empty($_GET['date_from'])){ print $_GET['date_from']; }else{ print date("Y-m-d"); } ?>">
	</div></td>

	<th>To</th>
    <td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date_to" value="<?php if(!empty($_GET['date_to'])){ print $_GET['date_to']; }else{ print date("Y-m-d"); } ?>">
	</div></td>
</tr>

<tr>
	<td colspan="4"><input type="submit" name="submit" value="Search" class="btn btn-danger"></td>
</tr>

</tbody>
</table>
</form>


<?php if(!empty($_GET['date_from']) && !empty($_GET['date_to'])){ ?> 

<script>
function delete_order_invoice(delete_id,delete_msg){
	var x = window.confirm("Are you sure to delete Challan Invoice " + delete_id + " ? ");
	if(x){
		//use ajax to run the check
		$.post("action_supplier_challan.php", { del_order_invoice: delete_id },function(result){
			if(result == 5){
				alert("Supplier CHALLAN INVOICE " + delete_id + " delete is :: Success !!");
				fn_delete_msg(delete_msg);
				window.location.reload(true);
			}else{
				alert(result);
			}
		});
	}else{
		// do nothing
	}
}

// delete msg
function fn_delete_msg(delete_msg){
	// send to server
	$.post("delete_msg_action.php", {delete_msg: delete_msg}, function(result){
		console.log("Delete is success!");
	});
}

// print challan
function cash_memo(data){
	window.open('challan_sales.php?inv='+data,'Invoice Print','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
}	
</script>

<style>
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-hover table-condensed table-striped table-bordered">

<thead>
<tr>
	<th> তারিখ</th>
	
	<th> চালান নং</th>
	
	<th> মহাজনের নাম </th>
	
	<th> সংখ্যা </th>
	
	<th> ওজন </th>
	
	<th>মোট টাকা </th>
	
	<th> এডিট/ডিলিট </th>
</tr>
</thead>

<tbody>
<?php 
$qry = $conn->prepare("SELECT A.*, sum(A.`bag`) AS `qty`, sum(A.`weight`) AS `weight`, sum(A.`total_price`) AS `total_price`, B.`name` AS `supplier_name` FROM `supplier_challan` A JOIN `supplier_setup` B ON (A.`supplier_id` = B.`id`) 
WHERE A.`date` BETWEEN '".$_GET['date_from']."' AND '".$_GET['date_to']."' AND A.`challan_no` <> '' GROUP BY A.`challan_no` ORDER BY A.`date` ASC , A.`challan_no` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch){ 

	$date = date("d-m-Y",strtotime($fetch['date']));
	
	$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, মহাজনের চালান নং: $fetch[challan_no], মহাজনের নাম: $fetch[supplier_name], সংখ্যা: $fetch[qty] বস্তা, ওজন: $fetch[weight] কেজি, মোট টাকা : $fetch[total_price], তারিখ: $fetch[date]";
?>

<tr>
	<td style="text-align:center; vertical-align: middle;"><?php echo date("d-m-Y",strtotime($fetch['date'])); ?> </td>
	
	<td style="text-align:center; vertical-align: middle;"><a href="javascript:cash_memo('<?php echo $fetch['challan_no']; ?>');"> <?php echo $fetch['challan_no']; ?> </a></td>
	
	<td style="text-align:left; vertical-align: middle;"><?php echo $fetch['supplier_name']; ?> </td>
	
	<td style="text-align:right; vertical-align: middle;"><?php echo $fetch['qty']; ?> </td>
	
	<td style="text-align:right; vertical-align: middle;"><?php echo $fetch['weight']; ?> </td>
	
	<td style="text-align:right; vertical-align: middle;"><?php echo $fetch['total_price']; ?> </td>
	
	<td style="text-align:center;">
		<?php if($fetch_operator['can_edit']=='1'){ ?>
			<a target="blink" title="EDIT" class="btn btn-sm btn-info" href="supplier_challan.php?previous_challan=<?php print $fetch['challan_no']; ?>">
				<i class="fa fa-edit"></i>  
			</a>
		<?php } ?>
		<?php if($fetch_operator['can_delete']=='1'){ ?>
			<a title="Full Challan DELETE" class="btn btn-sm btn-danger" href="javascript:delete_order_invoice('<?php print $fetch['challan_no']; ?>','<?php print $delete_msg; ?>');">
				<i class="fa fa-trash-o"></i> 
			</a>
		<?php } ?>	
	</td>
</tr>

<?php } //while ?>

</tbody>
</table>

<?php  } ?>

</div>

<!-- /.col -->
</div>
 <!-- /.row -->
</div>

    
</div>      
</div>      

	
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include ("footer.php") ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
<?php// include("change.php")?>
  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->
<?php include("aljs.php") ?>
<!-- Page script -->

</body>
</html>