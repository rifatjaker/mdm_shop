<?php
require_once('auth.php');
include("db.php");

if(!empty($_GET['id'])){ 
	$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '$_GET[id]' "); 
	$qry->execute();
	$fetch_member = $qry->fetch(PDO::FETCH_ASSOC);
}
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
  
        
 
<script>
//########## BRANCH NAME #############

function bank_debit(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_bank_name2").innerHTML="";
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
    document.getElementById("load_bank_name2").innerHTML=xmlhttp.responseText;
    }
  }
document.getElementById("load_bank_name2").innerHTML="Loading...";  
xmlhttp.open("GET","load/bank_info.php?bank_branch="+str,true);
xmlhttp.send();
}

//########## BANK NAME #############

function bank_debit2(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_acc_name2").innerHTML="";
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
    document.getElementById("load_acc_name2").innerHTML=xmlhttp.responseText;
    }
  }
document.getElementById("load_acc_name2").innerHTML="Loading...";  
xmlhttp.open("GET","load/bank_info.php?bank_name_id="+str,true);
xmlhttp.send();
}

//########## ACCOUNT NAME #############

function bank_debit3(str)
{
var xmlhttp;    
if (str=="")
  {
  document.getElementById("load_account_balance2").innerHTML="";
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
    document.getElementById("load_account_balance2").innerHTML=xmlhttp.responseText;
    }
  }
document.getElementById("load_account_balance2").innerHTML="Loading...";  
xmlhttp.open("GET","load/bank_info.php?bank_account_id="+str,true);
xmlhttp.send();
}

//########## PAY MODE #############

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

//########## WITHDRWY - BRANCH NAME #############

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

//##########  WITHDRWY - BANK NAME #############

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

//##########  WITHDRWY - ACCOUNT NAME #############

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

<!--######################-->
function confirm_remove(remove_id){
var r=confirm("Are you sure to delete it ?");
if(r==true){
window.location="bank_chart_remove.php?chart_id="+remove_id;
}
else{}	
}
</script>


		
        
<?php   
if(!empty($_POST['submit']) and $_POST['submit']=='Save Data'){
    
## VD
$bank_id = addslashes($_POST['account_name2']); // UPPER BANK
$taka_joma = addslashes($_POST['total_taka_joma']);
$marfot = addslashes($_POST['joma_marfot']);
if(!empty($_POST['bjoma2'])){ $bjoma = addslashes($_POST['bjoma2']); }else{ $bjoma = 0; }
$balance = $taka_joma + $bjoma;

$poster = $_SESSION['MDMSHOP_MILLS_MANAGEMENT']; 
$date = date_create("$_POST[mdate]");
$mdate = date_format($date,"Y-m-d");
$mtime = date("h:i:s a");

## LOAN AC INFO
$qry = $conn->prepare("SELECT * FROM `bank_loan_info` WHERE `id` = '".$_POST['loan_acc']."' AND `status` = 'runing' ");
$qry->execute();
$result = $qry->fetch(PDO::FETCH_ASSOC);

if(!empty($result['id'])){ $loan_id = $result['id']; }else{ $loan_id = 0; } 


## BY BANK
if($_POST['pay_mode']=='By Bank'){

$bank_id2 = addslashes($_POST['account_name']); // BOTTOM BANK

if($_POST['loan_acc'] == '' && $bank_id == $bank_id2){
?>
<script> alert("Sorry ! you can't transfer balance to same bank account."); </script>
<?php	
	}else{

if($_POST['loan_acc'] == '' && $taka_joma > $bjoma){
?>
	<script> 
		alert("Sorry ! your bank balance is not available for this transection."); 
	</script>
<?php
	}else{
	
$qry = $conn->prepare("SELECT `bank_name`, RIGHT(`account_no`,4) AS `account_no` FROM `bank_setup` WHERE `bank_id` = '$bank_id2' ");	
$qry->execute();
$bank_fetch2 = $qry->fetch(PDO::FETCH_ASSOC);
	
$qry_bank = $conn->exec("INSERT INTO `bank_joma` (`bank_id` , `s_b_id` , `loan_id` , `byer` , `total_taka` , `prodan` , `joma_date` , `joma_time` , `poster` , `bank_status` , `on_way` , `which_form`, `godown`) 
VALUES('0' , '$bank_id' , '".$loan_id."' , 'Bank Debit' , '$taka_joma' , '$bank_id2' , '$mdate' , '$mtime' , '$poster' , 'joma' , 'active' , 'Withdraw From: $bank_fetch2[bank_name],$bank_fetch2[account_no] $result[ac_no]', '".$fetch_operator['branch']."')");
$ins_id = $conn->lastInsertId();

if($qry_bank){

$query = $conn->exec("INSERT INTO `bank_joma` (`bank_id`, `s_b_id`, `byer`, `u_total_taka`, `joma`, `balance`, `check_no`, `prodan`, `joma_date`, `joma_time`, `poster`, `bank_status`, `on_way`, `lc_id`, `which_form`, `withdraw_check`, `godown`) 
VALUES('0', '$bank_id2', '$marfot', '$taka_joma', '$bjoma', '$balance', '0', '0', '$mdate','$mtime', '$poster', 'uttolon', 'active', '$ins_id', 'outer', '0', '".$fetch_operator['branch']."')");

?>
<script> 
	alert("Bank Deposit:- Successfully Done !!"); 
	location.replace("bank_debit_credit.php?menu=5"); 
</script>
<?php
	} //close if brace
else{
?>
	<script> 
		alert("Bank Deposit:- Save Failed."); 
	</script>
<?php	
	} //ELSE
	
	} //ELSE
	
	} //ELSE
	
	
	
	}else if($_POST['pay_mode']=='By Cash'){
	
$query = $conn->exec("INSERT INTO `bank_joma` (`bank_id` , `s_b_id` , `loan_id` , `byer` , `total_taka` , `joma` , `balance` , `joma_date` , `joma_time` , `poster` , `bank_status` , `on_way` , `which_form`, `godown`) 
VALUES('0' , '$bank_id' , '".$loan_id."' , '$marfot' , '$taka_joma' , '0' , '$balance' , '$mdate' , '$mtime' , '$poster' , 'joma' , 'active' , 'By Cash $result[ac_no]', '".$fetch_operator['branch']."') ") ;

if($query){
?>

<script> 
	alert("Bank Deposit:- Successfully Done !!"); 
	location.replace("bank_debit_credit.php?menu=5"); 
</script>
	
<?php 
}else{
?>
	<script> 
		alert("Bank Deposit:- Save Failed."); 
	</script>
	
<?php }
	
	} // CASH
	
	
	}else{
		// do nothing
	}
?>       

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
           <a href="bank.php"> ব্যাংক ডিপোজিট  &raquo;&raquo; <?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> ব্যাংক ডিপোজিট </li>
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

<form role="form" action="bank_debit_credit.php?menu=5" method="post">   
   
<table class="table table-hover table-condensed table-striped table-bordered">
		
<?php
	if(!empty($fetch_member['subject_name'])){
		$brance2 = addslashes($fetch_member['subject_name']);
	}elseif(!empty($_POST['brance2'])){
		$brance2 = addslashes($_POST['brance2']);
	}else{
		$brance2 = '';
	}
?>

<tr>                
	<th>Bank Branch: </th>
	<td><select required class="form-control input-sm" name="brance2" id="brance2" onChange="bank_debit(this.value+'@'+'no_cheque');">

		<option value="">--- Select One ---</option>

<?php 
$qry = $conn->prepare("SELECT `bank_branch` FROM `bank_setup` GROUP BY `bank_branch` ORDER BY `bank_branch` ASC ");
$qry->execute();
$query = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){?>

<option <?php if($brance2==$fetch['bank_branch']){ ?> selected="selected" <?php } ?> value="<?php echo $fetch['bank_branch']; ?>"> <?php echo $fetch['bank_branch']; ?> </option>
<?php }// WHILE	?>

		</select></td>


<?php
	if(!empty($fetch_member['joma_bank_name2'])){
		$joma_bank_name2 = addslashes($fetch_member['joma_bank_name2']);
	}elseif(!empty($_POST['joma_bank_name2'])){
		$joma_bank_name2 = addslashes($_POST['joma_bank_name2']);
	}else{
		$joma_bank_name2 = '';
	}
?>
        
        
	<th> Bank Name:</th>
	<td><div id="load_bank_name2">

		<select required class="form-control input-sm" name="joma_bank_name2" id="joma_bank_name2" onChange="bank_debit2(this.value+'@'+'no_cheque');">

			<option value="">--- Select One ---</option>

			<?php    
			$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '$joma_bank_name2' ORDER BY `bank_name` ASC ");		
			$qry->execute();
            $query = $qry->fetchAll(PDO::FETCH_ASSOC);
            foreach($query AS $fetch){?>

			<option <?php if($joma_bank_name2==$fetch['bank_id']){ ?> selected="selected" <?php } ?> value="<?php echo $fetch['bank_id']; ?>"> <?php echo "$fetch[bank_name]"; ?> </option><?php } ?>

		</select></div></td>
</tr>


<?php
	if(!empty($fetch_member['account_name2'])){
		$account_name2 = addslashes($fetch_member['account_name2']);
	}elseif(!empty($_POST['account_name2'])){
		$account_name2 = addslashes($_POST['account_name2']);
	}else{
		$account_name2 = '';
	}
?>

<tr>      
	<th>A/c Info: </th>
	<td><div id="load_acc_name2">

		<select required class="form-control input-sm" name="account_name2" id="account_name2" onChange="bank_debit3(this.value+'@'+'no_cheque');">
				<option value="">--- Select One ---</option>

			<?php
			$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '$account_name2' ORDER BY `bank_id` ASC ");	
			$qry->execute();
            $query = $qry->fetchAll(PDO::FETCH_ASSOC);
            foreach($query AS $fetch){?>	
			<option <?php if($account_name2==$fetch['bank_id']){ ?> selected="selected" <?php } ?> title="Account no: <?php echo $fetch['account_no']; ?>" value="<?php echo $fetch['bank_id']; ?>"> <?php echo "$fetch[accounter_name] - $fetch[account_no] - $fetch[acc_cat]"; ?> </option>
			<?php } ?>        

		</select>
		
<?php
	if(!empty($fetch_member['loan_id'])){
		$loan_id = addslashes($fetch_member['loan_id']);
	}elseif(!empty($_GET['loan_acc'])){
		$loan_id = addslashes($_GET['loan_acc']);
	}else{
		$loan_id = '';
	}
?>

	<select style="font-weight:bold;" class="form-control input-sm" name="loan_acc" id="loan_acc" onChange="bank_debit3(this.value+'@'+'no_cheque');">

	<option value="">--- Select Loan A/c ---</option>
	
<?php	
	$qry = $conn->prepare("SELECT * FROM `bank_loan_info` WHERE `bank_pk_id` = '$account_name2' ORDER BY `ac_no` ASC ");	
	$qry->execute();
        $query = $qry->fetchAll(PDO::FETCH_ASSOC);
        foreach($query AS $fetch2){?>	
	<option <?php if($loan_id == $fetch2['id']){ ?> selected <?php } ?> value="<?php echo $fetch2['id']; ?>"> <?php echo "$fetch2[ac_no] - $fetch2[loan_type]"; ?> </option>
<?php } ?>

	</select></div></td>
	

	<th> Balance:</th> 
	<td><div id="load_account_balance2">
    
<?php 
if(!empty($_POST['loan_acc'])){
	$qry = $conn->prepare("SELECT sum(`total_taka`) AS `total_taka`, sum(`u_total_taka`) AS `u_total_taka`
	FROM `bank_joma` WHERE `loan_id` = '$loan_id' AND `loan_id` <> '0' AND `on_way` = 'active' ");
	$qry->execute();
	$fetch_jamount = $qry->fetch(PDO::FETCH_ASSOC);
	$total_joma = number_format($fetch_jamount['total_taka'] - $fetch_jamount['u_total_taka'],2,'.','');
}else{
	$qry = $conn->prepare("SELECT sum(`total_taka`) AS `total_taka`, sum(`u_total_taka`) AS `u_total_taka` 
	FROM `bank_joma` WHERE `s_b_id` = '$account_name2' AND `loan_id` = '0' AND `on_way` = 'active' ");
	$qry->execute();
	$fetch_jamount = $qry->fetch(PDO::FETCH_ASSOC);
	$total_joma = number_format($fetch_jamount['total_taka'] - $fetch_jamount['u_total_taka'],2,'.','');
}
?>
	
		<input READONLY class="form-control input-sm" type="text" name="bjoma" value="<?php echo $total_joma; ?>">
   
    </div></td>
</tr>

<?php
	if(!empty($fetch_member['pay_mode'])){
		$pay_mode2 = addslashes($fetch_member['pay_mode']);
	}elseif(!empty($_POST['pay_mode'])){
		$pay_mode2 = addslashes($_POST['pay_mode']);
	}else{
		$pay_mode2 = '';
	}
?>
        
<tr>
	<th> Transaction Mode: </th>
	<td><select required class="form-control input-sm" name="pay_mode" id="pay_mode" onChange="fn_pay_mode(this.value+'@'+'no_cheque');">

			<option value=""> &raquo;&raquo; Select One &laquo;&laquo; </option>
			
			<option title="Amount Withdraw From Below Bank A/c" <?php if($pay_mode2=='By Bank'){?> selected <?php } ?> value="By Bank"> By Bank </option>
			<option <?php if($pay_mode2=='By Cash'){?> selected <?php } ?> value="By Cash"> By Cash </option>

	</select></td>
</tr>

<tr>
	<td colspan="4"><div id="bank_or_cash_load" style="border:1px solid black; color:red;">	
    
<?php if($pay_mode2=='By Bank'){?>

<?php
	if(!empty($fetch_member['brance'])){
		$brance2 = addslashes($fetch_member['brance']);
	}elseif(!empty($_POST['brance'])){
		$brance2 = addslashes($_POST['brance']);
	}else{
		$brance2 = '';
	}
?>
        
<tr>
	<th> Branch: </th>
	<td><select required  class="form-control input-sm" name="brance" id="brance" onChange="bank_debit4(this.value+'@'+'no_cheque');">

		<option value="">--- Select One ---</option>

		<?php 
			$query = $conn->prepare("SELECT `bank_branch` FROM `bank_setup` GROUP BY `bank_branch` ORDER BY `bank_branch` ASC ");
			$qry->execute();
	                $query = $qry->fetchAll(PDO::FETCH_ASSOC);
			foreach($query AS $fetch){?>
				<option <?php if($brance2==$fetch['bank_branch']){ ?> selected="selected" <?php } ?> value="<?php echo $fetch['bank_branch']; ?>"> <?php echo $fetch['bank_branch']; ?> </option>
		<?php }// WHILE	?>
		</select></td>

	
<?php
	if(!empty($fetch_member['joma_bank_name'])){
		$joma_bank_name = addslashes($fetch_member['joma_bank_name']);
	}elseif(!empty($_POST['joma_bank_name'])){
		$joma_bank_name = addslashes($_POST['joma_bank_name']);
	}else{
		$joma_bank_name = '';
	}
?>    
    
	<th>Bank Name: </th>
    <td><div id="load_branch"><select required class="form-control input-sm" name="joma_bank_name" id="joma_bank_name"  onChange="bank_debit5(this.value+'@'+'no_cheque');">
	
		<option value="">--- Select One ---</option>

		<?php    
		$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '$joma_bank_name' ORDER BY `bank_name` ASC ");		
		$qry->execute();
	        $query = $qry->fetchAll(PDO::FETCH_ASSOC);
		foreach($query AS $fetch){?>

		<option <?php if($joma_bank_name==$fetch['bank_id']){ ?> selected="selected" <?php } ?> value="<?php echo $fetch['bank_id']; ?>"> <?php echo "$fetch[bank_name]"; ?> </option><?php } ?>

		</select></div></td>
</tr>

<?php
	if(!empty($fetch_member['account_name'])){
		$account_name = addslashes($fetch_member['account_name']);
	}elseif(!empty($_POST['account_name'])){
		$account_name = addslashes($_POST['account_name']);
	}else{
		$account_name = '';
	}
?>
        
<tr>        
	<th>A/c Name: </th>
	<td><div id="load_account_name"><select required class="form-control input-sm" name="account_name" id="account_name"  onChange="bank_debit6(this.value+'@'+'no_cheque');">

		<option value="">--- Select One ---</option>
<?php
$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '$account_name' ORDER BY `bank_id` ASC ");	
$qry->execute();
$query = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){?>
<option <?php if($account_name==$fetch['bank_id']){ ?> selected <?php } ?> title="Account no: <?php echo $fetch['account_no']; ?>" value="<?php echo $fetch['bank_id']; ?>"> <?php echo "$fetch[accounter_name] - $fetch[account_no] - $fetch[acc_cat]"; ?> </option>
<?php } ?> 

	</select>
	
<?php
	if(!empty($fetch_member['loan_id'])){
		$loan_id2 = addslashes($fetch_member['loan_id']);
	}elseif(!empty($_POST['loan_acc2'])){
		$loan_id2 = addslashes($_POST['loan_acc2']);
	}else{
		$loan_id2 = '';
	}
?>

	<select class="form-control input-sm" style="font-weight:bold;" name="loan_acc2" id="loan_acc2" onChange="bank_debit6(this.value+'@'+'no_cheque'+'@'+'loan_acc');">

	<option value="">--- Select Loan A/c ---</option>
	
<?php	
$qry = $conn->prepare("SELECT * FROM `bank_loan_info` WHERE `bank_pk_id` = '$account_name' ORDER BY `ac_no` ASC ");	
$qry->execute();
$query = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch4){?>
<option <?php if($loan_id2 == $fetch4['id']){ ?> selected <?php } ?> value="<?php echo $fetch4['id']; ?>"> <?php echo "$fetch4[ac_no] - $fetch4[loan_type]"; ?> </option>

<?php } //close while brace	?>

	</select></div></td>

	<th> Balance: </th>
	<td><div id="load_account_balance">
    

<?php 
if(!empty($_POST['loan_acc2'])){
	$qry = $conn->prepare("SELECT sum(`total_taka`) AS `total_taka`, sum(`u_total_taka`) AS `u_total_taka` FROM `bank_joma` WHERE `loan_id` = '$loan_id2' AND `loan_id` <> '0' AND `on_way` = 'active' ");
	$qry->execute();
	$fetch_jamount = $qry->fetch(PDO::FETCH_ASSOC);
	$total_joma = number_format($fetch_jamount['total_taka'] - $fetch_jamount['u_total_taka'],2,'.','');
}else{
	$qry = $conn->prepare("SELECT sum(`total_taka`) AS `total_taka`, sum(`u_total_taka`) AS `u_total_taka` FROM `bank_joma` WHERE `s_b_id` = '$account_name' AND `loan_id` = '0' AND `on_way` = 'active' ");
	$qry->execute();
	$fetch_jamount = $qry->fetch(PDO::FETCH_ASSOC);
	$total_joma = number_format($fetch_jamount['total_taka'] - $fetch_jamount['u_total_taka'],2,'.','');
}
?>
	
<input READONLY class="form-control input-sm" type="text" name="bjoma2" value="<?php echo $total_joma; ?>">
    
    </div></td>
</tr>
	
<?php
	}else if($pay_mode2=='By Cash'){
echo "<center><font color=red> Now It Is Cash Transaction </font></center>";
	}
?> 

    </div></td>
</tr>
    

<?php
	if(!empty($_POST['total_taka_joma'])){
		$total_taka_joma = addslashes($_POST['total_taka_joma']);
	}else{
		$total_taka_joma = '';
	}
?>
        
<tr>
	<th>Amount: </th>  
	<td><input required class="form-control input-sm" type="number" name="total_taka_joma" id="total_taka_joma" value="<?php echo $total_taka_joma; ?>" /></td>
    
    	
<?php
	if(!empty($_POST['mdate'])){
		$mdate = addslashes($_POST['mdate']);
	}else{
		$mdate = date("m/d/Y");
	}
?>
 
	<th>Date: </th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print $mdate; ?>" name="mdate" id="datepicker" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-end-date="0d"></td>
</tr>

<?php
	if(!empty($_POST['joma_marfot'])){
		$joma_marfot = addslashes($_POST['joma_marfot']);
	}else{
		$joma_marfot = '';
	}
?>

<tr>  
	<th> Particular: </th>
    <td><input type="text" name="joma_marfot" class="form-control input-sm" id="joma_marfot" value="<?php echo $joma_marfot; ?>"></td>
    
    <td><input type="submit" name="submit" class="btn btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /></td>
</tr>
    
</form>   

</table>

<div style="width:100%;"><?php include("bank_debit_chart.php"); ?></div>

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
<?php include ("footer.php"); ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
<?php include("change.php");?>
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