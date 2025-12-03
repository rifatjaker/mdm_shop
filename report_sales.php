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
	  <a href="report_sales.php"><font color="green"><b> বিক্রয় পণ্য রিপোর্ট </b></font></a>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
	<li class="active"> বিক্রয় পণ্য রিপোর্ট  </li>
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

<form target="blink" action="sales_report.php" method="GET">
		
<table class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>কাস্টমারের নাম</th>
	<td colspan=3> <select class="form-control input-sm select2" style="width: 100%;" id="customer_id" name="customer_id">
	<option value=""> সকল কাস্টমার ও মহাজন </option>
	
	 <optgroup label="------ কাস্টমার লিস্ট ------">
	<?php 
		$qry_customer = $conn->prepare("SELECT * FROM `customer_setup` ORDER BY `name` ASC");
		$qry_customer->execute();
		$fatch_customer_list  = $qry_customer->fetchAll(PDO::FETCH_ASSOC);
		foreach($fatch_customer_list  AS $result_customer){  
		?>
			<option value="<?php print $result_customer['id']; ?>@customer"> <?php print "$result_customer[name] - $result_customer[address]"; ?> </option>
	<?php 
		} 
	?>
	</optgroup>
	
	<optgroup label="------ মহাজন লিস্ট ------">
	<?php 
		$qry_s = $conn->prepare("SELECT * FROM `supplier_setup` ORDER BY `name` ASC");
		$qry_s->execute();
		$fatch_s_list  = $qry_s->fetchAll(PDO::FETCH_ASSOC);
		foreach($fatch_s_list  AS $result_s){  
		?>
			<option value="<?php print $result_s['id']; ?>@supplier"> <?php print "$result_s[name] - $result_s[address]"; ?> </option>
	<?php 
		} 
	?>
	</optgroup>
	
	</select>
	</td>
</tr>

<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date" value="<?php print date("Y-m-01");?>">
	</div>
	</td>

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
</div>
</div>


<div class="row">
<div class="col-md-12">
<div class="table-responsive">	

<h4>
	<font color="red"><b> বিক্রয় পণ্য ডিলিট </b></font>
</h4>

<form action="report_sales.php" method="GET">

<table class="table table-hover table-condensed table-striped table-bordered">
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
// DELETE ORDER INVOICE
function delete_order_invoice(del_order_invoice,delete_msg){
	
	var x = window.confirm("Are you sure to delete Challan Invoice " + del_order_invoice + " ? ");
	if(x){
		
		//use ajax to run the check
		$.post("json_value.php", { del_order_invoice: del_order_invoice }, function(result){
			
			if(result == 7){
				
				alert("CHALLAN INVOICE " + del_order_invoice + " DELETE is :: Success !!");
				$("#"+del_order_invoice).hide(2000);
				fn_delete_msg(delete_msg);
				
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
	<th>চালান নং</th>
	<th>কাস্টমারের নাম</th>
	<th>মোট সংখ্যা</th>
	<th>মোট টাকা</th>
	<th>সেটিং</th>
</tr>
</thead>

<tbody>
<?php 
$qry = $conn->prepare("SELECT A.`buyer_type`, sum(A.`quantity`) AS `quantity`, sum(A.`total_value`) AS `total_value`, A.`challan_no`, A.`date`, CONCAT(B.`name`,',',B.`address`) AS `customer`, CONCAT(E.`name`,',',E.`address`) AS `sup_name` 

FROM `info_primery_delivery` A 
LEFT JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 
LEFT JOIN `supplier_setup` E ON (A.`customer_id` = E.`id`)

WHERE A.`date` BETWEEN '".$_GET['date_from']."' AND '".$_GET['date_to']."' AND A.`challan_no` <> '0' AND A.`quantity` <> '0' GROUP BY A.`challan_no` ORDER BY A.`date` ASC, A.`challan_no` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch){ 
	
	$date = date("d-m-Y",strtotime($fetch['date']));
	
	if($fetch['buyer_type'] == 'Customer'){
	
		$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, বিক্রয় চালান নং: $fetch[challan_no], ক্রেতা: $fetch[customer], সংখ্যা: $fetch[quantity] বস্তা, টাকা: $fetch[total_value], তারিখ: $fetch[date]";
		
	}else{
		
		$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, বিক্রয় চালান নং: $fetch[challan_no], মহাজন: $fetch[sup_name], সংখ্যা: $fetch[quantity] বস্তা,  টাকা: $fetch[total_value], তারিখ: $fetch[date]";
	}	
?>

<tr id="<?php echo $fetch['challan_no']; ?>">

	<td><?php echo $date; ?> </td>
	<td><?php echo $fetch['challan_no']; ?> </td>
	
	<td>
		<?php 
		if($fetch['buyer_type'] == 'Customer'){
			echo "<font color=blue><b title=\"কাস্টমার\"> $fetch[customer] </b></font>"; 
		}else{
			echo "<font color=magenta><b title=\"মহাজন\"> $fetch[sup_name] </b></font>"; 
		}	
		?> 
	</td>
	
	<td style="text-align:right;"><?php print number_format($fetch['quantity'],2,'.',''); ?> </td>
	<td style="text-align:right;"><?php print number_format($fetch['total_value'],2,'.','') ?></td>
	
	<td style="text-align:center;">
		<?php if($fetch_operator['can_edit']=='1'){ ?>
			<a title="Full Challan Edit" class="btn btn-success" href="sales.php?invoice=<?php print $fetch['challan_no']; ?>"><i class="fa fa-edit"></i></a>
		<?php } ?>	
		
		<?php if($fetch_operator['can_delete']=='1'){ ?>
			<a title="Full Challan DELETE" class="btn btn-danger" href="javascript:delete_order_invoice('<?php print $fetch['challan_no']; ?>','<?php print $delete_msg; ?>');"><i class="fa fa-trash-o"></i></a>
		<?php } ?>	
	</td>
</tr>

<?php } //while ?>

</tbody>
</table>

<?php } ?>

</div>
</div>
</div>

<!-- end -->

</div>
<!-- /.col -->
</div>

</section>
<!-- /.row -->
</div>       
<!-- /.content-wrapper -->
<?php include ("footer.php") ?>

<!-- /.content -->
</div>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
<!-- Create the tabs -->
<?php // include("change.php")?>
</aside>
<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
   immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
<!-- ./wrapper -->
<?php include("aljs.php") ?>
<!-- Page script -->

</body>
</html>