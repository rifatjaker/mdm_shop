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
           <a href="customer_ledger.php"> কাস্টমার লেজার </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> কাস্টমার লেজার </li>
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
		window.open('k_customer_ledger_info.php?id='+k_id+'&'+"startd="+sd+'&'+"endd="+ed,'Customer Ledger','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=980,height=600');
	}
}

//all custoemr balance at a glance
function all_customer_ledger(address,date){
	if(address=='' || date==''){
		alert("Please Select All Necessary Fields For Details");
	}else{
		window.open('all_customer_ledger.php?address='+address+'&'+"date="+date,'All Customer Ledger','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=950,height=600');
	}
}	

// Customer Due List - Area Wise
function fn_customer_balance_advance(area,to,zero_balance,customer_type,report_name){
	if(area==''){
		alert("Select - Customer Area");
		$("#address").select2('focus');
	}else if(to==''){
		alert("Select - Date");
		$("#cbl_date").focus();
	}else{
		window.open("bs4/customer_balance_summary.php?area="+area+"&to="+to+"&"+"zero_balance="+zero_balance+"&"+"customer_type="+customer_type,report_name +" List","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=1360,height=800");
	}
}

// emergency list
function fn_emegency_call(date){
	
	if(date==''){
		alert("Select - Date");
	}else{
		window.open("bs4/emergency_call_list.php?date="+date, "Emergency Call List","toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=1300,height=800");
	}
	
}
</script>

<style>
#table tr td { border:1px solid #CCCCCC; !important; vertical-align: middle; }
#table tr th { border:1px solid #CCCCCC; !important; vertical-align: middle; }
.table tr th{ font-size:13px; font-family:verdana; font-weight:bold; vertical-align: middle; }
.table tr td{ font-size:13px; font-family:verdana; font-weight:normal; vertical-align: middle; }
</style>

<form>
<table id="table" class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th align="right">Name: </th>
	<td colspan="4"><select class="form-control input-sm select2" style="width:100%;" id="kb_l_id">

		<option value="">--- Select One --</option>
        
		<?php 
			$sql = $conn->prepare("SELECT * FROM `customer_setup` ORDER BY `name` ASC");
			$sql->execute();
			$fetch_supplier = $sql->fetchAll(PDO::FETCH_ASSOC);
			foreach($fetch_supplier AS $supplier_list){	
		?>
		<option value="<?php echo $supplier_list['id']; ?>"> <?php echo $supplier_list['name']; ?> - <?php echo $supplier_list['address']; ?></option> <?php } ?>
        
	</select></td>
</tr>

<tr>
	<th align="right">Date: </th>
	<td><input type="date" id="sdate" class="form-control input-sm" value="<?php print date("Y-m-01"); ?>" /></td>

	<th align="right">To: </th>
	<td><input type="date" id="edate" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" /></td>
	
	<td> <input type="button" value="Search Now" id="submit" onClick="port_sup_ledger(kb_l_id.value,sdate.value,edate.value);" class="btn btn-warning" /> </td>
</tr>

</table>

</form>


<!--#########################-->

<h4 class="panel"> সকল কাস্টমারের ব্যালেন্স </h4>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tr>
	<th align="right">Area: </th>
	<td><select class="form-control input-sm select2" style="width:100%;" id="address">

		<option value="All"> সকল কাস্টমারের ব্যালেন্স </option>
        
		<?php 
			$sql = $conn->prepare("SELECT * FROM `customer_setup` WHERE `area` <> '' GROUP BY `area` ORDER BY `area` ASC");
			$sql->execute();
			$fetch_supplier = $sql->fetchAll(PDO::FETCH_ASSOC);
			foreach($fetch_supplier AS $supplier_list){	
		?>
		<option value="<?php echo $supplier_list['area']; ?>"> <?php echo $supplier_list['area']; ?></option> <?php } ?>
        
	</select></td>
	
	<th align="right">Date: </th>
	<td><input type="date" id="cbl_date" class="form-control input-sm" value="<?php print date("Y-m-d"); ?>" /></td>
</tr>
<tr>	
	<td colspan="4" align="center">
		<input type="button" value="General Search" id="submit" class="btn btn-sm btn-success" onClick="all_customer_ledger(address.value,cbl_date.value);" />
		
		<input type="button" value="Advance Search" id="submit" class="btn btn-sm btn-info" onClick="fn_customer_balance_advance(address.value,cbl_date.value,'no','','All Customer');" />
		
		<input class="btn btn-sm btn-danger" type="button" id="submit" onclick="fn_customer_balance_advance(address.value,cbl_date.value,'no','Black','Black Customer');" value="Black Customer" />
		
		<input type="button" value="Zero Customer" id="submit" class="btn btn-sm btn-primary" onClick="fn_customer_balance_advance(address.value,cbl_date.value,'yes','','Zero Customer');" /> 
		
		<input class="btn btn-sm btn-danger" type="button" id="submit" onclick="fn_emegency_call(cbl_date.value);" value="Emergency Call" />
	</td>
</tr>
</table>



<!--#########################-->

<h4>
	<font color="red"><b> কাস্টমার রিসিভ ডিলিট </b></font>
</h4>

<form action="customer_ledger.php" method="GET">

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
	
	<td></td>
	<td><input type="submit" name="submit" value="Search" class="btn btn-danger"></td>
</tr>

</tbody>
</table>
</form>

<br />

<?php if(!empty($_GET['date_from']) && !empty($_GET['date_to'])){ ?> 

<script>
function delete_order_invoice(del_order_invoice,delete_msg){
	var x = window.confirm("Are you sure to delete Customer Receive Invoice " + del_order_invoice + " ? ");
	if(x){
		//use ajax to run the check
		$.post("json_value.php", { del_order_invoice: del_order_invoice }, function(result){
			if(result == 7){
				alert("Customer Receive Invoice " + del_order_invoice + " delete is :: Success !!");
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
	<th>কাস্টমারের নাম</th>
	<th>মোট টাকা</th>
	<th>ডিলিট</th>
</tr>
</thead>

<tbody>
<?php 
$qry = $conn->prepare("SELECT sum(A.`receive`) AS `receive`, A.`challan_no`, A.`date`, CONCAT(B.`name`,',',B.`address`) AS `customer`
 
FROM `info_primery_delivery` A 
LEFT JOIN `customer_setup` B ON (A.`customer_id` = B.`id`) 

WHERE A.`date` BETWEEN '".$_GET['date_from']."' AND '".$_GET['date_to']."' AND A.`receive` <> '0' AND A.`quantity` = '0' AND A.`buyer_type` = 'Customer' GROUP BY A.`challan_no` ORDER BY A.`date` ASC, A.`challan_no` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch){ 
	
	$date = date("d-m-Y",strtotime($fetch['date']));
	
	$delete_msg = "অ্যাডমিন! $fetch_operator[username] এই তথ্য মুছে দিয়েছে, ক্রেতার জমা ইনভয়েস নং: $fetch[challan_no], ক্রেতার নাম: $fetch[customer], জমা টাকা: $fetch[receive], তারিখ: $fetch[date]";
?>

<tr id="<?php echo $fetch['challan_no']; ?>">

	<td><?php echo $date; ?> </td>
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
<?php } //while ?>
</tbody>
</table>

<?php } ?> 


<br />

<h4>
	<font color="green"><b> অগ্রিম চেক গ্রহণ তালিকা </b></font>
</h4>

<form action="customer_ledger.php" method="GET">

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date_from2" value="<?php if(!empty($_GET['date_from2'])){ print $_GET['date_from2']; }else{ print date("Y-m-01"); } ?>">
	</div></td>

	<th>To</th>
    <td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date_to2" value="<?php if(!empty($_GET['date_to2'])){ print $_GET['date_to2']; }else{ print date("Y-m-t"); } ?>">
	</div></td>
	
	<td></td>
	<td><input type="submit" name="submit" value="Search" class="btn btn-success"></td>
</tr>
</tbody>
</table>
</form>


<?php if(!empty($_GET['date_from2']) && !empty($_GET['date_to2'])){ ?>

<script>
// delete
function confirm_remove(remove_id){
	var r=confirm("Are you sure to delete it ?");
	if(r==true){
		window.location="advance_cheque_remove.php?chart_id="+remove_id;
	}else{
		// do nothing
	}	
}
</script>

<style>
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<!-- /.box-header -->
<div class="box-body table-responsive no-padding">
<table id="example1" class="table table-hover table-condensed table-striped table-bordered">
<thead>
<tr>
	<th style="text-align:center;">Inv</th>
	<th style="text-align:center;">Issue Date</th>
	<th style="text-align:center;">Cheque Date</th>
	<th style="text-align:center;">Operator</th>
	<th style="text-align:center;">Customer Name</th>
	<th style="text-align:center;">Particular</th>
	<th style="text-align:center;">Cheque No.</th>
	<th style="text-align:center;">Cheque Amount</th>
	<th style="text-align:center;">Cheque Status</th>
	<th style="text-align:center;">Action</th>
</tr>
</thead>
<tbody>
<?php
$sql = $conn->prepare("SELECT 

	advance_cheque_receive.id,
	date_format(advance_cheque_receive.datetime,'%d-%m-%Y') AS issue_date,
	date_format(advance_cheque_receive.cheque_date,'%d-%m-%Y') AS cheque_date,
	admins.username AS operator,
	CONCAT(customer_setup.name,', ',customer_setup.address) AS customer_info,
	advance_cheque_receive.particular,
	advance_cheque_receive.cheque_number,
	advance_cheque_receive.cheque_amount,
	advance_cheque_receive.cheque_status
	
FROM advance_cheque_receive 
LEFT JOIN admins ON (advance_cheque_receive.user_id = admins.id) 
LEFT JOIN customer_setup ON (advance_cheque_receive.customer_id = customer_setup.id) 

WHERE advance_cheque_receive.cheque_date BETWEEN '".$_GET['date_from2']."' AND '".$_GET['date_to2']."' ORDER BY advance_cheque_receive.id ASC "); 
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($select_item AS $fetch){

echo "<tr>
		<td style=\"text-align:center;\"> $fetch[id] </td>
		<td> $fetch[issue_date] </td>
		<td style=\"text-align:center;\"> $fetch[cheque_date] </td>
		<td> $fetch[operator]</td>
		<td> $fetch[customer_info] </td>		
		<td> $fetch[particular] </td>
		<td style=\"text-align:center;\"> $fetch[cheque_number] </td>
		<td style=\"text-align:right;\">"; print number_format($fetch['cheque_amount'],2,'.',','); print "</td>
		<td style=\"text-align:center;\"> $fetch[cheque_status] </td>

		<td style=\"text-align:center;\">
			<a class=\"btn btn-success btn-xs\" href=\"advance_cheque_receive.php?id=$fetch[id]\"><i class=\"fa fa-edit\"></i></a>
			
			<a class=\"btn btn-danger btn-xs\" href=\"javascript:confirm_remove('$fetch[id]&customer_info=$fetch[customer_info]&bank_info=$fetch[particular]&cheque_number=$fetch[cheque_number]&cheque_amount=$fetch[cheque_amount]');\" title=\"Invoice: $fetch[id]\"> <i class=\"fa fa-trash-o\"></i> </a>
		</td>
</tr>";

}//close while brace
?>
</tbody>
</table>

<?php } ?>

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