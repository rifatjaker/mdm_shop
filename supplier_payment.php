<?php
require_once('auth.php');
include("db.php");
?>

<!DOCTYPE html>
<html>
<?php include("header.php"); ?>
<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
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
           <a href="supplier_payment.php"> মহাজন পেমেন্ট &raquo;&raquo; <?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> মহাজন পেমেন্ট </li>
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

<script>
function fn_challan_info(){
	var order_challan = $('#order_challan').val();
	// before load
	document.getElementById('supplier_load').innerHTML = 'loading...';
	document.getElementById('transport_load').innerHTML = 'loading...';
	document.getElementById('product_load').innerHTML = 'loading...';
	//use ajax to run the check
	$.post("json_value.php", { order_challan: order_challan },
	function(result){
		document.getElementById('supplier_load').innerHTML = result['supplier_load'];
		document.getElementById('transport_load').innerHTML = result['transport_load'];
		document.getElementById('product_load').innerHTML = result['product_load'];
		document.getElementById('order_quantity').value = result['order_quantity'];
		document.getElementById('receive_quantity').value = result['receive_quantity'];
		document.getElementById('order_weight').value = result['order_weight'];
		document.getElementById('receive_weight').value = result['receive_weight'];
		document.getElementById('previous_quantity').value = result['previous_quantity'];
		document.getElementById('previous_weight').value = result['previous_weight'];
		document.getElementById('challan_rate').value = result['challan_rate'];
	});
}

// stock check
function stock_check(){
var previous_weight = parseFloat(document.getElementById('previous_weight').value);
var weight = parseFloat(document.getElementById('weight').value);
	
if(previous_weight < weight) { 
	alert("Sorry !! আপনার রিসিভ ওজন বর্তমান ব্যালেন্স ওজন থেকে বেশি"); 
	document.getElementById('weight').value = ''; 
}
}
</script>


<style>
a{
text-decoration:none;
}
#cart_table tr td { font-size:12px; font-family:verdana; }
#cart_table tr th { font-size:12px; font-family:verdana; }
</style>

<form action="port_sup_payment_action.php" method="post" id="personal_details" onSubmit="document.getElementById('submit').disabled=true;">

<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">

<script>
// GET PRESENT BALANCE
function fn_supplier_balance(){
	var buyer_type = 'Supplier';
	var customer_id = $('#kb_p_id').val();
	$.post("json_value.php", { pv_customer_id: customer_id,buyer_type: buyer_type },
	function(result){
		document.getElementById('balance').value = result['previous_balance'];
	});
}
</script>

<tr>
	<th align="right">Supplier:</th>
	<td><select required class="form-control input-sm select2" name="kb_p_id" id="kb_p_id" onChange="fn_supplier_balance();">

			<option value="">--- Select One ---</option>
            
        <?php 
			$sql = $conn->prepare("SELECT * FROM `supplier_setup` ORDER BY `name` ASC");
			$sql->execute();
			$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);
			foreach($select_item AS $fetch_data){
		?> 
		<option value="<?php echo $fetch_data['id']; ?>"> <?php echo $fetch_data['name']; ?> - <?php echo $fetch_data['address']; ?></option> <?php } ?>

	</select></td>
	
	<th align="right"> Balance:</th>
	<td><input type="number" step="0.01" readonly class="form-control input-sm" id="balance" name="balance" value="0.00"></td>
</tr>

<tr>
	<th align="right"> Pay Mode:</th>
	<td><select required class="form-control input-sm" name="pay_mode" id="pay_mode" onChange="fn_pay_mode(this.value+'@'+'no_cheque');">

			<option value="">--- Select One ---</option>
			
			<option value="By Cash"> By Cash </option>
			
			<?php
				if($fetch_operator['designation'] != 'cashier'){
			?>		
			<option value="By Bank"> By Bank </option>
			<?php /* <option value="By Challan Sales"> By Challan Sales </option> */ ; ?>
			<?php
				}
			?>	

	</select></td>
</tr>


<script type="text/javascript">
//########## PAY MODE #############
function fn_pay_mode(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("bank_or_cash_load").innerHTML="Loading...";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("bank_or_cash_load").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","load/pay_mode.php?pay_mode_q="+str,true);
xmlhttp.send();
}

//########## WITHDRWY - BRANCH NAME #############

function bank_debit4(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_branch").innerHTML="Loading...";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("load_branch").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","load/withdraw_bank_info.php?bank_branch="+str,true);
xmlhttp.send();
}

//##########  WITHDRWY - BANK NAME #############

function bank_debit5(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_account_name").innerHTML="Loading...";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("load_account_name").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","load/withdraw_bank_info.php?bank_name_id="+str,true);
xmlhttp.send();

}

//##########  WITHDRWY - ACCOUNT NAME #############

function bank_debit6(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_account_balance").innerHTML="Loading...";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("load_account_balance").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","load/withdraw_bank_info.php?bank_account_id="+str,true);
xmlhttp.send();
}
</script>


<tr>
	<th style=" color:#FF0000;" colspan="4" align="left"> <b> Withdraw From >> </b> </th>
</tr>

<tr>
	<td colspan="4"> <div id="bank_or_cash_load" style="border:1px solid #CCCCCC;"></div> </td>
</tr>

<tr>
	<th align="right"> Amount: </th>
	<td><input type="number" step="0.01" required class="form-control input-sm" name="total_pay" id="amount" /></td>
</tr>

<tr>
	<th align="right"> Date: </th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print date("m/d/Y"); ?>" name="mdate" id="datepicker" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-end-date="0d"></td>
    
    <th align="right"> Particular: </th>
	<td><textarea required placeholder="Type Challan No. Ex: 1 for add this payment in challan ledger" class="form-control input-sm" name="marfot" id="marfot"></textarea></td>
</tr>

<tr>
	<td colspan="4" align="right"><input type="submit" name="submit" id="submit" class="btn btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /></td>
</tr>

</table>		

</form>

<div id="psp_chart"><?php include("psp_joma_chart.php"); ?></div>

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

<script type="text/javascript" src="formload.js"></script>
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
	
	/*var kb_p_id = $("#personal_details [name='kb_p_id']").val();
	if (!kb_p_id) {
		errors += ' - Please Enter ** Name **\n';
	}*/

	if (errors) {
		errors = 'The following errors occurred:\n' + errors;
		alert(errors);
		return false;
	} else {
		// Submit our form via Ajax and then reset the form
		$("#personal_details").ajaxSubmit({success:showResult});
		return false;
	}

}

function showResult(data) {

	if (data =='save_failed') {
		alert('Form save failed, please contact your administrator');
		$('#submit').attr("disabled", false);
		return false;
		} 
	
	else if (data == 'amount_cross') {
		alert('Sorry! Supplier Payment Is Over The Bank Balance');
		$('#submit').attr("disabled", false);
		return false;
	}

	else if (data == 'scl_over') {
		alert('Sorry! Transection Invalid because of Supplier credit limit is over for this month.');
		$('#submit').attr("disabled", false);
		return false;
	}
	
	else{
		$("#personal_details").clearForm().clearFields().resetForm();
		alert('Supplier Payment is:- Success !!');
		window.open('supplier_payment_voucher.php?memo_id='+data,'Supplier Payment Voucher','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=680,height=500');
		$("#psp_chart").load("psp_joma_chart.php");
		$('#submit').attr("disabled", false);
		return false;
	}

}
	
// Remove
function confirm_remove(remove_id){
var r=confirm("Are you sure to delete it ?");
if(r==true){
window.location="psp_chart_remove.php?chart_id="+remove_id;
}
else{}
}
</script>

<!-- Page script -->

</body>
</html>