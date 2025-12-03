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
      <a href="report_transport_challan.php"><font color="green"><b> ট্রান্সপোর্ট চালান  রিপোর্ট  </b></font></a>
        
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">ট্রান্সপোর্ট চালান রিপোর্ট  </li>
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

<form target="blink" action="transport_challan_report.php" method="GET">	
	
<table class="table table-hover table-condensed table-striped table-bordered">
<tbody>

<tr>
  <th>গোডাউনে নাম</th>
  <td colspan=3><select class="form-control input-sm select2" style="width:100%" id="godown" name="godown">
			<option value=""> সকল গোডাউন </option>
	<?php
		$qry_g = $conn->prepare("SELECT `panel` FROM `admins` WHERE `panel` <> 'all' GROUP BY `panel` ORDER BY `panel` ASC");
		$qry_g->execute();
		$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_g_list AS $result_g){  
		?>
			<option value="<?php print $result_g['panel']; ?>"> <?php print "$result_g[panel]"; ?> </option>
	<?php } ?>			
	</select></td>
</tr>

<tr>
   <th>ট্রান্সপোর্টের নাম</th>
	<td colspan=3> <select class="form-control select2" style="width: 100%;" id="transport_id" name="transport_id">
	<option value=""> সকল ট্রান্সপোর্ট </option>
			
	<?php 
		$qry_transport = $conn->prepare("SELECT * FROM `transport_setup` ORDER BY `company_name` ASC");
		$qry_transport->execute();
		$fatch_transport_list = $qry_transport->fetchAll(PDO::FETCH_ASSOC);
		foreach($fatch_transport_list AS $result_transport){  
		?>
			<option value="<?php print $result_transport['id']; ?>"> <?php print "$result_transport[company_name] - $result_transport[proprietor_name]"; ?> </option>
	<?php } ?>

   </select></td>
</tr>

<tr>
   <th>পণ্যের নাম</th>
	<td colspan=3> <select class="form-control select2" style="width: 100%;" id="product_id" name="product_id">
	<option value=""> সকল পণ্য </option>
			
	<?php 
		$sql = $conn->prepare("SELECT * FROM `product_setup` WHERE product_type='কাঁচামাল পণ্য' ORDER BY `product_name` ASC");
		$sql->execute();
		$fatch_p_list = $sql->fetchAll(PDO::FETCH_ASSOC);
		foreach($fatch_p_list AS $result_p){  
		?>
			<option value="<?php print $result_p['id']; ?>"> <?php print "$result_p[product_name]"; ?> </option>
	<?php } ?>

   </select></td>
</tr>

<tr>
  <th>Date</th>
		<td><input required type="date" class="form-control input-sm" name="date" value="<?php print date("Y-m-d");?>" ></td>

	<th>To</th>
		<td><input required type="date" class="form-control input-sm" name="to" value="<?php print date("Y-m-d");?>" ></td>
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

            <!-- /.col -->
          </div>
          <!-- /.row -->
		  
		  

<div class="row">
<div class="col-md-12">
<div class="table-responsive">	

<h4>
	<font color="red"><b> ট্রান্সপোর্ট চালান  এডিট / ডিলিট </b></font>
</h4>

<form action="report_transport_challan.php" method="GET">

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
function delete_order_invoice(challan_no,order_challan,delete_msg){
	
	var x = window.confirm("Are you sure to delete Challan Invoice " + challan_no + " ? ");
	if(x){
		
		//use ajax to run the check
		$.post("action_transport_challan.php", { challan_no: challan_no, order_challan: order_challan }, function(result){
			
			if(result == 5){
				
				alert("CHALLAN INVOICE " + challan_no + " DELETE is :: Success !!");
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
	<th> তারিখ</th>
	
	<th> চালান নং</th>
	
	<th>ট্রান্সপোর্টের নাম </th>
	
	<th> মোট সংখ্যা </th>
	
	<th> ভাড়া </th>
	
	<th>ডেলিভারী</th>
	
	<th>স্কেল</th>
	
	<th> মোট ভাড়া </th>
	
	<th> এডিট/ডিলিট </th>
</tr>
</thead>

<tbody>
<?php 
$qry = $conn->prepare("SELECT A.*, sum(A.`quantity`) AS `quantity`, sum(A.`weight`) AS `weight`, sum(A.`rent`) AS `rent`,sum(A.`delivery`) AS `delivery`,sum(`scale`) AS `scale`,B.`company_name` AS `transport_name` 

FROM `transport_challan` A 
JOIN `transport_setup` B ON (A.`transport_id` = B.`id`) 

WHERE A.`date` BETWEEN '".$_GET['date_from']."' AND '".$_GET['date_to']."' AND A.`challan_no` <> '' GROUP BY A.`challan_no` ORDER BY A.`date` ASC , A.`challan_no` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch){ 
	
	$date = date("d-m-Y",strtotime($fetch['date']));
	
	$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, ট্রান্সপোর্ট চালান নং: $fetch[challan_no], ট্রান্সপোর্ট: $fetch[transport_name], সংখ্যা: $fetch[quantity] বস্তা, ভাড়া: $fetch[rent], তারিখ: $fetch[date]";
?>

<tr>
    <td style="text-align:left;"> <?php print date("d-m-Y",strtotime($fetch['date'])); ?> </td>
	<td style="text-align:center;"><?php print $fetch['challan_no']; ?></td>
	<td style="text-align:center;"><?php print $fetch['transport_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($fetch['quantity'],2,'.',''); ?></td>	
    <td style="text-align:right;"><?php print number_format($fetch['rent'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($fetch['delivery'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($fetch['scale'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print $total_rent = number_format($fetch['rent'] + $fetch['delivery'] + $fetch['scale'],2,'.',''); ?></td>
	
	<td style="text-align:center;">
		<?php if($fetch_operator['can_edit']=='1'){ ?>
			<a target="blink" title="EDIT" class="btn btn-info" href="transport_challan.php?previous_challan=<?php print $fetch['challan_no']; ?>">
				<i class="fa fa-edit"></i>  
			</a>
		<?php } ?>
		<?php if($fetch_operator['can_delete']=='1'){ ?>
			<a title="Full Challan DELETE" class="btn btn-danger" href="javascript:delete_order_invoice('<?php print $fetch['challan_no']; ?>','<?php print $fetch['order_challan']; ?>','<?php print $delete_msg; ?>');"><i class="fa fa-trash-o"></i></a>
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
