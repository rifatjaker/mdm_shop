<?php
require_once('auth.php');
include("db.php");
?>

<!DOCTYPE html>
<html>
<?php include("header.php"); ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
<?php  include("top_header.php"); ?>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <?php include("admin_nav.php"); ?>
    <!-- /.sidebar -->
  </aside>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
           <a href="supplier_ledger.php"> মহাজন লেজার </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> মহাজন লেজার </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	
	<!-- SELECT2 EXAMPLE -->
      <div class="box box-default">

<!-- /.box-header -->
<div class="box-body">
<div class="row">
<div class="col-md-12">
<div class="table-responsive">

<script type="text/javascript">
function port_sup_ledger(k_id,sd,ed){
	if(k_id=='' || sd=='' || ed=='' ){
		alert("Please Select All Necessary Fields For Details");
	}else{
		window.open('k_suplier_ledger_info1.php?id='+k_id+'&'+"startd="+sd+'&'+"endd="+ed,'Supplier Ledger','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=980,height=600');
	}
}

//all balance at a glance
function all_port_sup_ledger(address,date){
	if(address=='' || date==''){
		alert("Please Select All Necessary Fields For Details");
	}else{
		window.open('all_port_sup_ledger.php?address='+address+'&'+"date="+date,'All Supplier Ledger','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=1024,height=600');
	}	
}	
</script>

<style>
#table tr td { border:1px solid #CCCCCC; !important; }
#table tr th { border:1px solid #CCCCCC; !important; }
.table tr th{ font-size:12px; font-family:verdana; font-weight:bold; }
.table tr td{ font-size:12px; font-family:verdana; font-weight:normal; }
</style>

<form>
<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tr>
	<th align="right">Name: </th>
	<td colspan="4"><select class="form-control input-sm select2" style="width:100%;" id="kb_l_id">

		<option value="">--- Select One --</option>
        
		<?php 
			$sql = $conn->prepare("SELECT * FROM `supplier_setup` ORDER BY `name` ASC");
			$sql->execute();
			$fetch_supplier = $sql->fetchAll(PDO::FETCH_ASSOC);
			foreach($fetch_supplier AS $supplier_list){	
		?>
		<option value="<?php echo $supplier_list['id']; ?>"> <?php echo $supplier_list['name']; ?> - <?php echo $supplier_list['address']; ?></option> <?php } ?>
        
	</select></td>
</tr>

<tr>
	<th align="right">Date: </th>
	<td style="padding:3px 3px 3px 3px;"><input type="date" id="sdate" class="form-control input-sm" value="<?php print date("Y-m-01"); ?>" /></td>

	<th align="right">To: </th>
	<td><input type="date" id="edate" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" /></td>
	
	<td> <input type="button" value="Search Now" id="submit" onClick="port_sup_ledger(kb_l_id.value,sdate.value,edate.value);" class="btn btn-warning" /> </td>
</tr>
</table>
</form>


<!--#########################-->

<h4 class="panel"> সকল মহাজনের ব্যালেন্স </h4>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th align="right">Area: </th>
	<td><select class="form-control input-sm select2" style="width:100%;" id="address">
			<option value="All"> সকল মহাজনের ব্যালেন্স </option>
			<?php 
				$sql = $conn->prepare("SELECT * FROM `supplier_setup` WHERE `area` <> '' GROUP BY `area` ORDER BY `area` ASC");
				$sql->execute();
				$fetch_supplier = $sql->fetchAll(PDO::FETCH_ASSOC);
				foreach($fetch_supplier AS $supplier_list){	
			?>
			<option value="<?php echo $supplier_list['area']; ?>"> <?php echo $supplier_list['area']; ?></option> <?php } ?>
		</select>
	</td>
	
	<th align="right">Date: </th>
	<td><input type="date" id="sbl_date" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" /></td>
	
	<td align="center"><input type="button" value="Search Now" id="submit" class="btn btn-success" onClick="all_port_sup_ledger(address.value,sbl_date.value);" /></td>
</tr>
</table>

<!--#########################-->

<h4 class="panel"> মহাজনের বকেয়া চালান </h4>

<form target="_blank" action="due_challan_view.php" method="GET">
<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tr>
	<th align="right">To: </th>
	<td><input type="date" id="to" name="to" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" /></td>
	<td><input type="submit" name="submit" value="Search Data" class="btn btn-danger"></td>
</tr>
</table>
</form>

<!--#########################-->

<h4>
	<font color="red"><b> মহাজনের রিসিভ ডিলিট </b></font>
</h4>

<form action="supplier_ledger.php" method="GET">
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


<?php 
if(!empty($_GET['date_from']) && !empty($_GET['date_to'])){ 
?> 

<script>
function delete_order_invoice(del_order_invoice,delete_msg){
	var x = window.confirm("Are you sure to delete Supplier Receive Invoice " + del_order_invoice + " ? ");
	if(x){
		//use ajax to run the check
		$.post("json_value.php", { del_order_invoice: del_order_invoice },function(result){
			if(result == 7){
				alert("Supplier Receive Invoice " + del_order_invoice + " delete is :: Success !!");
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
</script>

<style>
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-hover table-condensed table-striped table-bordered">

<thead>
<tr>
	<th>তারিখ</th>
	<th>রিসিভ চালান নং</th>
	<th>মহাজনের  নাম</th>
	<th>মোট টাকা</th>
	<th>ডিলিট</th>
</tr>
</thead>

<tbody>
<?php 
$qry = $conn->prepare("SELECT sum(A.`receive`) AS `receive`, A.`challan_no`, A.`date`, CONCAT(B.`name`,',',B.`address`) AS `customer` 

FROM `info_primery_delivery` A 
LEFT JOIN `supplier_setup` B ON (A.`customer_id` = B.`id`) 

WHERE A.`date` BETWEEN '".$_GET['date_from']."' AND '".$_GET['date_to']."' AND A.`receive` <> '0' AND A.`quantity` = '0' AND A.`buyer_type` = 'Supplier' GROUP BY A.`challan_no` ORDER BY A.`date` ASC, A.`challan_no` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch){ 
	
	$date = date("d-m-Y",strtotime($fetch['date']));
	
	$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, মহাজনের জমা ইনভয়েস নং: $fetch[challan_no], মহাজনের নাম: $fetch[customer], জমা টাকা: $fetch[receive], তারিখ: $fetch[date]";
?>

<tr id="<?php echo $fetch['challan_no']; ?>">

	<td><?php echo date("d-m-Y",strtotime($fetch['date'])); ?> </td>
	<td><?php echo $fetch['challan_no']; ?> </td>
	<td><?php echo $fetch['customer']; ?> </td>
	<td style="text-align:right;"><?php print number_format($fetch['receive'],2,'.','') ?></td>
	
	<td style="text-align:center;">
		<?php 
		if($fetch_operator['can_delete']=='1'){ 
		?>
			<a class="btn btn-danger" href="javascript:delete_order_invoice('<?php print $fetch['challan_no']; ?>','<?php print $delete_msg; ?>');">
				<i class="fa fa-trash-o"></i> 
			</a>
		<?php 
		} 
		?>	
	</td>
</tr>

<?php 
} //while 
?>

</tbody>
</table>

<?php 
} 
?>



</div>
</div>
<!-- /.col -->

	<!-- /.col -->
  </div>
  <!-- /.row -->
</div>
<!-- /.box-body -->

</div>
  
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php include("footer.php"); ?>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
<!-- Create the tabs -->
<?php include("change.php"); ?>
</aside>
<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
   immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->
<?php include("aljs.php"); ?>
<!-- Page script -->

</body>
</html>