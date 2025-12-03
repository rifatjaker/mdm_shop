<?php 
include("auth.php"); 
include("db.php");
include("clean.php"); 
?>
<!DOCTYPE html>
<html>
<?php include ("header.php") ?>
<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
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
      <h1><a href="advance_cheque_receive.php"><font color="green"><b>অগ্রিম চেক গ্রহণ</b></font></a></h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
        <li class="active">অগ্রিম চেক গ্রহণ</li>
      </ol>
    </section>

<!-- Main content -->
<section class="content">

<div class="box"> 
<!-- /.box-header -->
<div class="box-body">
<div class="table-responsive">

<style>
#customer_rec_form tr td { font-size:12px; font-family:verdana; }
#customer_rec_form tr th { font-size:12px; font-family:verdana; }
</style>
	
<form action="advance_cheque_receive_action.php" method="post" id="personal_details">

<table id="customer_rec_form" class="table table-hover table-condensed table-striped table-bordered">

<script>
// GET PRESENT BALANCE
function get_customer_bl(){
	
	// html data
	var buyer_type = 'Customer';
	var customer_id = $('#customer_id').val();
	$("#bl_loading").html("<font color=red>Loading...</font>");
	
	// send to server
	$.post("json_value.php", { pv_customer_id: customer_id,buyer_type: buyer_type },
	function(result){
		$("#bl_loading").html("পূর্বের বকেয়া");
		document.getElementById('previous_balance').value = result['previous_balance'];
	});
}
</script>

<?php
// html data
$edit_id = (!empty($_GET['id'])) ? clean($_GET['id']) : '0';

// INVOICE DATA
$sql = $conn->prepare("SELECT * FROM `advance_cheque_receive` WHERE id='".$edit_id."' ");
$sql->execute();
$fetch_inv = $sql->fetch(PDO::FETCH_ASSOC);

// edit value selected
if(!empty($fetch_inv['customer_id'])){
	$customer_id = $fetch_inv['customer_id'];
}else{
	$customer_id = '';
}
?>

<tr>
	<th>কাস্টমারের নাম:</th>
	<td ><select required class="form-control select2" style="width: 100%;" id="customer_id" name="customer_id" onchange="get_customer_bl()">
			<option value="">সিলেক্ট করুন </option>
<?php
$qry_customer = $conn->prepare("SELECT * FROM `customer_setup` ORDER BY `name` ASC");
$qry_customer->execute();
$fach_customer_list = $qry_customer->fetchAll(PDO::FETCH_ASSOC);
foreach($fach_customer_list AS $result_customer){  
?>
	<option <?php if($customer_id==$result_customer['id']){ ?> selected <?php } ?> value="<?php print $result_customer['id']; ?>"><?php print "$result_customer[name] - $result_customer[address]"; ?></option>
<?php } ?>

	</select></td>

<?php
if(!empty($fetch_inv['previous_balance'])){
	$previous_balance = number_format($fetch_inv['previous_balance'],2,'.','');
}else{
	$previous_balance = '';
}
?>
	
	<th id="bl_loading">পূর্বের বকেয়া:</th>
	<td><input readonly type="number" class="form-control input-sm" name="previous_balance" id="previous_balance" value="<?php print $previous_balance; ?>" /></td>
</tr>

<?php
if(!empty($fetch_inv['cheque_number'])){
	$cheque_number = $fetch_inv['cheque_number'];
}else{
	$cheque_number = '';
}
?>

<tr>
	<th align="right">অগ্রিম চেক নম্বর:</th>
	<td><input required type="text" name="cheque_number" id="cheque_number" class="form-control input-sm" autocomplete="off" value="<?php print $cheque_number; ?>" /></td>

<?php
if(!empty($fetch_inv['cheque_amount'])){
	$cheque_amount = number_format($fetch_inv['cheque_amount'],2,'.','');
}else{
	$cheque_amount = '';
}
?>
	
	<th align="right">অগ্রিম চেকের পরিমাণ:</th>
	<td><input required type="number" step="0.01" name="cheque_amount" id="cheque_amount" class="form-control input-sm" autocomplete="off"  value="<?php print $cheque_amount; ?>" /></td>
</tr>

<?php
if(!empty($fetch_inv['cheque_date'])){
	$cheque_date = date("m/d/Y",strtotime($fetch_inv['cheque_date']));
}else{
	$cheque_date = date("m/d/Y");
}
?>

<tr>
	<th align="right"> অগ্রিম চেকের তারিখ: </th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print $cheque_date; ?>" name="cheque_date" id="datepicker" data-provide="datepicker" data-date-start-date="0d"></td>

<?php
if(!empty($fetch_inv['particular'])){
	$particular = $fetch_inv['particular'];
}else{
	$particular = '';
}
?>
   
    <th align="right">বিশেষ/মন্তব্য:</th>
	<td><textarea required name="particular" id="acr_particular" class="form-control input-sm"><?php print $particular; ?></textarea></td>
</tr>

<?php
if(!empty($fetch_inv['cheque_status'])){
	$cheque_status = $fetch_inv['cheque_status'];
}else{
	$cheque_status = 'Pending';
}
?>

<tr>
	<th>চেকের অবস্থা:</th>
	<td>
		<select required class="form-control select2" style="width: 100%;" id="cheque_status" name="cheque_status">
			<option value="">সিলেক্ট করুন</option>
			<option <?php if($cheque_status=='Pending'){ ?> selected <?php } ?> value="Pending">Pending</option>
			<option <?php if($cheque_status=='Passed'){ ?> selected <?php } ?> value="Passed">Passed</option>
			<option <?php if($cheque_status=='Dishonour'){ ?> selected <?php } ?> value="Dishonour">Dishonour</option>
		</select>
	</td>
</tr>

<tr>
	<td colspan="6" align="right">
		<input type="submit" name="submit" id="submit" class="btn btn-success" value="<?php if(!empty($_GET['id'])){ print "Update Data"; }else{ print "Save Data"; } ?>" />
		
		<input type="hidden" name="edit_id" id="edit_id" value="<?php print $edit_id; ?>" />
	</td>
</tr>

</table>
</form>

<div id="advance_cheque_list" style="width:100%;"><?php include("advance_cheque_list.php"); ?></div>

</div>
</div>
</div>
<!-- /.box-body -->
<!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include ("footer.php"); ?>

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

<script type="text/javascript" src="forms.js"></script>
<script type="text/javascript">
$("document").ready(function() {
	$("#personal_details").submit(function() {
		processDetails();
		return false;
	});
});

function processDetails() {

	var errors = '';

	/*var cust_area = $("#personal_details [name='area']").val();
	if (!cust_area) {
		errors += ' - Please Select ** Area **\n';
	}*/

	if (errors){
		errors = 'The following errors occurred:\n' + errors;
		alert(errors);
		return false;

	}else{
		
		$('#submit').val("Please Wait").addClass('submit');
		$('#submit').attr("disabled", true);
		// Submit our form via Ajax and then reset the form
		$("#personal_details").ajaxSubmit({success:showResult});
		return false;
	}
}

function showResult(data) {

	if(data == 'save_failed'){
		
		alert('Form save failed, Because You Entered Duplicate Value');
		$('#submit').val("Save Data").addClass('submit');
		$('#submit').attr("disabled", false);
		return false;
		
	 }else{

		$("#personal_details").clearForm().clearFields().resetForm();
		alert('Advance cheque receive is:- Success !!');
		$("#advance_cheque_list").load("advance_cheque_list.php");
		$('#submit').val("Save Data").addClass('submit');
		$('#submit').attr("disabled", false);
		return false;
	}
}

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
<!-- Page script -->

</body>
</html>