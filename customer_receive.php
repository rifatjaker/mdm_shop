<?php include("auth.php"); ?>
<!DOCTYPE html>
<html>
<?php include("db.php"); ?>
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
      <h1><a href="customer_receive.php"><font color="green"><b>কাস্টমার রিসিভ</b></font></a></h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
        <li class="active">কাস্টমার রিসিভ</li>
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
	
<form action="kpaiker_joma_action.php" method="post" id="personal_details">

<table id="customer_rec_form" class="table table-hover table-condensed table-striped table-bordered">

<script>
// GET PRESENT BALANCE
function get_customer_bl(){
  var buyer_type = 'Customer';
  var customer_id = $('#customer_id').val();
  $("#bl_loading").html("<font color=red>Loading...</font>");
  $.post("json_value.php", { pv_customer_id: customer_id,buyer_type: buyer_type }, function(result){
    $("#bl_loading").html("পূর্বের বকেয়া");
    document.getElementById('previous_balance').value = result['previous_balance'];
  });
}
</script>

<tr>
	<th>কাস্টমারের নাম</th>
	<td ><select required class="form-control select2" style="width: 100%;" id="customer_id" name="customer_id" onchange="get_customer_bl()">
				<option value="">সিলেক্ট করুন </option>
		<?php
			$qry_customer = $conn->prepare("SELECT * FROM `customer_setup` ORDER BY `name` ASC");
			$qry_customer->execute();
			$fach_customer_list = $qry_customer->fetchAll(PDO::FETCH_ASSOC);
			foreach($fach_customer_list AS $result_customer){  
			?>
				<option value="<?php print $result_customer['id']; ?>"> <?php print "$result_customer[name] - $result_customer[address]"; ?> </option>
		<?php } ?>
		
	</select></td>
	
	<th id="bl_loading">পূর্বের বকেয়া</th>
	<td><input readonly type="number" class="form-control input-sm" name="previous_balance" id="previous_balance" ></td>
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
document.getElementById("bank_or_cash_load").innerHTML="Loading...";   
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
document.getElementById("load_branch").innerHTML="Loading...";   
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
document.getElementById("load_account_name").innerHTML="Loading...";   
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
document.getElementById("load_account_balance").innerHTML="Loading...";   
xmlhttp.open("GET","load/withdraw_bank_info.php?bank_account_id="+str,true);
xmlhttp.send();
}
</script>

<tr>
	<th align="right"> মোড অফ রিসিভ:</th>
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
	<th style="color:#FF0000;" colspan="4" align="left"> <b> TRANSFER TO >> </b> </th>
</tr>

<tr>
	<td colspan="4"> <div id="bank_or_cash_load" style="border:1px solid #CCCCCC;"></div> </td>
</tr>

<tr>
	<th align="right">রিসিভ টাকা:</th>
	<td><input required type="number" step="0.01" name="joma" id="amount" class="form-control input-sm" autocomplete="off" /></td>
</tr>

<tr>
	<th align="right"> তারিখ: </th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print date("m/d/Y"); ?>" name="mdate" id="datepicker" data-provide="datepicker" data-date-start-date="01-01-2011"  data-date-end-date="0d"></td>
        
    <th align="right">বিশেষ/মন্তব্য:</th>
	<td><textarea required name="particular" id="particular" class="form-control input-sm"></textarea></td>
</tr>

<tr>
	<td colspan="6" align="right"> <input type="submit" name="submit" id="submit" class="btn btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /> </td>
</tr>

</table>
</form>

<div id="kj_chart" style="width:100%;"><?php include("khorid_joma_chart.php"); ?></div>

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

	if (errors) {
		errors = 'The following errors occurred:\n' + errors;
		alert(errors);
		return false;

	} else {
		$('#submit').val("Please Wait").addClass('submit');
		$('#submit').attr("disabled", true);
		// Submit our form via Ajax and then reset the form
		$("#personal_details").ajaxSubmit({success:showResult});
		return false;
	}

}

function showResult(data) {

	if (data == 'save_failed') {
		alert('Form save failed, Because You Entered Duplicate Value');
		$('#submit').val("Save Data").addClass('submit');
		$('#submit').attr("disabled", false);
		return false;
		
	 }else if (data == 'memo_pending') {
		alert('Sorry ! Your One Cash Memo Is Pending. Please At First Final It Now.');
		window.location = "sales.php";
		return false;
		
	 }else{
		$("#personal_details").clearForm().clearFields().resetForm();
		alert('CUSTOMER RECEIVE is:- Success !!');
		window.open('cust_pay.php?pay_inv='+data,'Customer Receive Memo','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=yes,copyhistory=no,width=550,height=400');
		$("#kj_chart").load("khorid_joma_chart.php");
		$('#submit').val("Save Data").addClass('submit');
		$('#submit').attr("disabled", false);
		return false;
	}

}

// delete
function confirm_remove(remove_id){
var r=confirm("Are you sure to delete it ?");
if(r==true){
	window.location="cust_joma_chart_remove.php?chart_id="+remove_id;
}
else{}	
}	
</script>
<!-- Page script -->

</body>
</html>