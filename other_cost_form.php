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
           <a href="others.php"> অন্যান্য খরচ &raquo;&raquo; <?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> অন্যান্য খরচ</li>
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

<form action="o_khoroj_action.php" method="post" id="personal_details" onSubmit="document.getElementById('submit').disabled=true;">

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th align="right">Ledger Head:</th>
	<td><select id="p_id_cost" name="p_id_cost" required class="form-control select2" style="width:100%;" onChange="getPageName_o_i_c_k(this.value)">

		<option value="">--- Select One ---</option>

<?php 
$qry = $conn->prepare("SELECT `subject_name` FROM `other_co_in_setup` WHERE `category` NOT IN ('debit') GROUP BY `subject_name` ORDER BY `subject_name` ASC");
$qry->execute();
$query=$qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){
?>	
	<option <?php print (!empty($_GET['subject_name']) && $_GET['subject_name'] == $fetch['subject_name']) ? 'selected' : ''; ?> value="<?php print $fetch['subject_name']; ?>"> <?php print $fetch['subject_name']; ?> </option>

<?php	
}
?>
	</select></td>

	<th align="right">Account Name:</th>
	<td><div id="load_o_khoroj_name"></div></td>
</tr>

<tr>					
	<th align="right">Balance:</th>
	<td colspan="3"><div id="load_o_khoroj_info"></div></td>
</tr>	


<script>
function fn_pay_mode(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("bank_or_cash_load").innerHTML="";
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

//LOAD BANK NAME 

function bank_debit4(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_branch").innerHTML="";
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

// LOAD ACCOUNT NAME

function bank_debit5(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_account_name").innerHTML="";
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

//LOAD BALANCE

function bank_debit6(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_account_balance").innerHTML="";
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

// truck list load
function fn_truck_list(){
	var ocp_id_name = $('#ocp_id_name').val();
	// before load
	document.getElementById('own_transport_load').innerHTML = 'loading...';
	//use ajax to run the check
	$.post("json_value.php", { transport_list_id: ocp_id_name },
	function(result){
		document.getElementById('own_transport_load').innerHTML = result['own_truck_no'];
	});
}
</script>


<tr>
	<th align="right"> Payment Mode:</th>
	<td><select name="pay_mode" id="pay_mode" required class="form-control input-sm" onChange="fn_pay_mode(this.value+'@'+'no_cheque');">

			<option value=""> &raquo;&raquo; Select One &laquo;&laquo; </option>
			
			<?php
				if($fetch_operator['designation'] != 'cashier'){
			?>		
			<option value="By Bank"> By Bank </option>
			<?php
				}
			?>	
			<option value="By Cash"> By Cash </option>

	</select></td>
</tr>

<tr>
	<td colspan="4"><div id="bank_or_cash_load" style="padding:10px; border:1px solid #CCCCCC; color:red;"></div> </td>
</tr>		

<tr>
	<th align="right">Amount: </th>
	<td><input required type="number" step="0.01" class="form-control input-sm" name="prodan" id="amount" onKeyUp="cal_o_khoroj();" autocomplete="off" /></td>

	<th align="right">Subtotal: </th>
	<td><input READONLY type="number" name="bortoman_joma" id="bortoman_joma" class="form-control input-sm" /></td>
</tr>

<tr>
	<th align="right"> Via: </th>
	<td><textarea name="cost_marfot" id="odc_via" class="form-control input-sm" rows="2"></textarea></td>
    
    <th align="right"> Date: </th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print date("m/d/Y"); ?>" name="mdate" id="datepicker" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-end-date="0d"></td>
</tr>    
    
<tr>
	<th align="right"> Particular: </th>
	<td id="own_transport_load"><textarea required name="d_re" id="odc_re" class="form-control input-sm" rows="2"></textarea></td>
	
	<td></td>
	<td><input type="submit" name="submit" id="submit" class="btn btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /></td>
</tr>

</table>

</form>
		

<div id="odc_chart" style="width:100%"><?php include("other_credit_chart.php"); ?></div>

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

	if (data == 'save_failed') {
		alert('Form save failed, please contact your administrator');
		$('#submit').attr("disabled", false);
		return false;
	}

	else if (data == 'credit_over') {
		alert('Sorry! your credit limit is over for this month');
		$('#submit').attr("disabled", false);
		return false;
	} 
	
	else if (data == 'amount_cross') {
		alert('Sorry! Transection Amount Over The Bank Balance.');
		$('#submit').attr("disabled", false);
		return false;
	}
	
	else {
		// clear form
		$("#amount").val('');
		$("#odc_via").val('');
		$("#odc_re").val('');
		// end
		alert('PAYMENT VOUCHER DATA is -> Success !!');
		window.open('cost_voucher.php?memo_id='+data,'Cost Voucher','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=650,height=500');
		$("#odc_chart").load("other_credit_chart.php");
		$('#submit').attr("disabled", false);
		return false;
	}
}

// calculation
function cal_o_khoroj(){
	var p_joma=parseInt(document.getElementById('purbar_joma').value);
	var prodan=parseInt(document.getElementById('amount').value);
	document.getElementById('bortoman_joma').value=p_joma - prodan;
}

// remove
function confirm_remove(remove_id){
	var r=confirm("Are you sure to delete it ?");
	if(r==true){
	window.location="odc_chart_remove.php?chart_id="+remove_id;
	}
	else{
		// do nothing
	}	
}	
// end

<?php if(!empty($_GET['subject_name'])){ ?>
$(function(){
	
	$.when( getPageName_o_i_c_k("<?php print (!empty($_GET['subject_name'])) ? $_GET['subject_name'] : ''; ?>") ).done(function(){
	setTimeout(function(){

	$.when( $("#ocp_id_name").val("<?php print (!empty($_GET['accounts_id'])) ? $_GET['accounts_id'] : ''; ?>") ).done(function(){
	setTimeout(function(){

	$.when( getPageName_o_i_c_k_n("<?php print (!empty($_GET['accounts_id'])) ? $_GET['accounts_id'] : ''; ?>") ).done(function(){
	setTimeout(function(){

	$.when( fn_truck_list() ).done(function(){
	setTimeout(function(){
		$("#d_re").val("<?php print (!empty($_GET['reason'])) ? $_GET['reason'] : ''; ?>");
		$("#amount").val("<?php print (!empty($_GET['ot_joma'])) ? $_GET['ot_joma'] : ''; ?>");
		cal_o_khoroj();
		$("#odc_via").val("<?php print (!empty($_GET['marfot'])) ? $_GET['marfot'] : ''; ?>");
	},1000);
	});	

	},1000);
	});	

	},1000);
	});

	},1000);
	});
	
});
<?php } ?>
</script>
<!-- Page script -->

</body>
</html>