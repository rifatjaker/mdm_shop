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

// remove
function confirmtest(id,filename){ 
var x = window.confirm("Are you sure you are ok?")
if(x){
	location.replace('bank_ledger.php?menu=5&do=delete&confirm=yes&id=' + id + '&page=' + filename);
}else{
 
}
}
</script>


<?php
if(!empty($_GET['do']) and $_GET['do'] == 'delete' and !empty($_GET['confirm']) and $_GET['confirm'] == 'yes' and !empty($_GET['id'])){
	
$bank_query = $conn->prepare("DELETE FROM `bank_joma` WHERE `lc_id` = '".addslashes($_GET['id'])."' AND `bank_status` <> 'lc'");
$bank_query->execute();

$bank_update = $conn->prepare("DELETE FROM `bank_joma` WHERE `bank_id` = '".addslashes($_GET['id'])."' ");
$bank_update->execute();
?>

<script>
alert('Delete is >> Successfully Done');
location.replace('bank_ledger.php?menu=5&account_name2=<?php print $_GET['s_b_id']; ?>&loan_acc=<?php print $_GET['loan_acc']; ?>&date=<?php print $_GET['date']; ?>&to=<?php print $_GET['to']; ?>');
</script>
        
<?php } ?>
       

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
	   <a href="bank.php"> ব্যাংক স্টেটমেন্ট </a>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
	<li class="active"> ব্যাংক স্টেটমেন্ট </li>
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
    
<form role="form" action="bank_ledger.php" method="get">  

<input required type="hidden" class="form-control input-sm" name="menu" value="5" style="width:200px;" id="menu">  


<table class="table table-hover table-condensed table-striped table-bordered">

<?php
	if(!empty($_GET['brance2'])){
		$brance2 = addslashes($_GET['brance2']);
	}else{
		$brance2 = '';
	}
?>
 
<tr>                
	<th>Branch: </th>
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
	if(!empty($_GET['joma_bank_name2'])){
		$joma_bank_name2 = addslashes($_GET['joma_bank_name2']);
	}else{
		$joma_bank_name2 = '';
	}
?>
        
        
	<th> Bank Name:</th>
	<td colspan=2><div id="load_bank_name2">
  
	<select required class="form-control input-sm" name="joma_bank_name2" id="joma_bank_name2" onChange="bank_debit2(this.value+'@'+'no_cheque');">

		<option value="">--- Select One ---</option>

	<?php    
	$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_branch` = '".$brance2."' GROUP BY `bank_name` ORDER BY `bank_name` ASC ");		
	$qry->execute();
    $query = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach($query AS $fetch){?>

	<option <?php if($joma_bank_name2==$fetch['bank_name']){ ?> selected <?php } ?> value="<?php echo $fetch['bank_name']; ?>"> <?php echo "$fetch[bank_name]"; ?> </option><?php } ?>

	</select></div></td>
</tr>

<?php
	if(!empty($_GET['account_name2'])){
		$account_name2 = addslashes($_GET['account_name2']);
	}else{
		$account_name2 = '';
	}
?>
        
<tr>      
	<th>A/c Info: </th>
	<td><div id="load_acc_name2">

	<select required class="form-control input-sm" name="account_name2" id="account_name2" onChange="bank_debit3(this.value+'@'+'no_cheque'+'@'+'general_acc');">
			<option value="">--- Select One ---</option>

<?php
	$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '$account_name2' ORDER BY `bank_id` ASC ");	
    $qry->execute();
    $query = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach($query AS $fetch){?>
    <option <?php if($account_name2 == $fetch['bank_id']){ ?> selected="selected" <?php } ?> title="Account no: <?php echo $fetch['account_no']; ?>" value="<?php echo $fetch['bank_id']; ?>"> <?php echo "$fetch[accounter_name] - $fetch[account_no]"; ?> </option>
<?php } ?>        

	</select>
	
<?php
	if(!empty($_GET['loan_acc'])){
		$loan_id = addslashes($_GET['loan_acc']);
	}else{
		$loan_id = '';
	}
?>

	<select style="font-weight:bold;" class="form-control input-sm" name="loan_acc" id="loan_acc" onChange="bank_debit3(this.value+'@'+'no_cheque'+'@'+'loan_acc');">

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
	<td colspan=2><div id="load_account_balance2">
    
    
<?php 
if(!empty($_GET['loan_acc'])){
	$qry = $conn->prepare("SELECT sum(total_taka) AS `total_taka`,sum(u_total_taka) AS `u_total_taka` FROM `bank_joma` WHERE `loan_id` = '$loan_id' AND `on_way` = 'active' ");
	$qry->execute();
	$fetch_jamount = $qry->fetch(PDO::FETCH_ASSOC);
	$total_joma = number_format($fetch_jamount['total_taka'] - $fetch_jamount['u_total_taka'],2,'.','');
}else{
	$qry = $conn->prepare("SELECT sum(total_taka) AS `total_taka`,sum(u_total_taka) AS `u_total_taka` FROM `bank_joma` WHERE `s_b_id` = '$account_name2' AND `loan_id` = '0' AND `on_way` = 'active' ");
	$qry->execute();
	$fetch_jamount = $qry->fetch(PDO::FETCH_ASSOC);
	$total_joma = number_format($fetch_jamount['total_taka'] - $fetch_jamount['u_total_taka'],2,'.','');
}
?>

<input READONLY class="form-control input-sm" type="text" name="bjoma" id="bjoma" value="<?php echo $total_joma; ?>" size="12">
    
    </div></td>
</tr>


<tr>
	<th> Date From:</th>
    <td><input required type="date" class="form-control input-sm" name="date" value="<?php if(!empty($_GET['date'])){ print $_GET['date'];}else{ print date("Y-m-d"); } ?>" id="date"></td> <!--onClick="showCalendar(this);"-->

	<th>Date To:</th>
    <td><input required type="date" class="form-control input-sm" name="to" value="<?php if(!empty($_GET['to'])){ print $_GET['to'];}else{ print date("Y-m-d"); } ?>" id="to"></td>
	
	<td><input type="submit" name="submit" class="btn btn-success" value="Search" /></td>
</tr>

 
</form>   

</table>

<script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>

<div id="printableArea">

<style>
#cart_table tr td { border:1px solid #CCCCCC; !important; }
#cart_table tr th { border:1px solid #CCCCCC; !important; }

a[href]:after {
    content: none !important;
  }
</style>

<?php if(!empty($_GET['date']) && !empty($_GET['to'])){
	
$sexplode = explode("-",$_GET['date']);
$eexplode = explode("-",$_GET['to']);

$qry = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '".$_GET['account_name2']."' ");
$qry->execute();
$bank_fetch = $qry->fetch(PDO::FETCH_ASSOC);	
?>

<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center; font-size:16px;"> <?php print $company; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"> Statement From: <?php print "$sexplode[2]/$sexplode[1]/$sexplode[0]"; ?> To: <?php print "$eexplode[2]/$eexplode[1]/$eexplode[0]"; ?> </th>
</tr>

<tr>
	<th style="text-align:center;"> <?php print "$bank_fetch[bank_name] ($bank_fetch[bank_branch]), $bank_fetch[accounter_name]($bank_fetch[acc_cat]), $bank_fetch[account_no]"; ?> </th>
</tr>

</table>


<?php
#####################################
########## LOAN A/C REPORT ##########
#####################################

if(!empty($_GET['loan_acc'])){ 

// bank info
$qry = $conn->prepare("SELECT * FROM `bank_loan_info` WHERE `id` = '".$_GET['loan_acc']."' ");
$qry->execute();
$result = $qry->fetch(PDO::FETCH_ASSOC);
	
$startd_date = date("d-m-Y",strtotime($result['date']));

## DAYS COUNT FROM LOAN OPENING DATE
$start = strtotime($result['date']);
$end = strtotime(date("Y-m-d"));
$days_between = ceil(abs($end - $start) / 86400);
?>

<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<th style="text-align:center;"> Loan A/c: <?php print "$result[ac_no] - $result[loan_type]"; ?> - Opening Date: <?php print $startd_date; ?> - <font color=red> Days Left: <?php print $result['duration'] - $days_between; ?> </font></th>
</tr>

</table>


<table class="table table-hover table-condensed table-striped table-bordered">

<thead>

<tr>
	<th rowspan=2 style="text-align:center;"> Action </th>
	<th rowspan=2 style="text-align:center;"> Inv </th>
	<th rowspan=2 style="text-align:center;"> Date</th>
	<th rowspan=2 style="text-align:center;"> Particular </th>
	<th colspan=2 style="text-align:center;"> Debit </th>
	<th colspan=2 style="text-align:center;"> Withdraw </th>
	<th colspan=2 style="text-align:center;"> Balance </th>
</tr>

<tr>
	<th style="text-align:center;" title="Principle Amount">P.A</th>
	<th style="text-align:center;" title="Interest Amount">I.A</th>
	
	<th style="text-align:center;" title="Principle Amount">P.A</th>
	<th style="text-align:center;" title="Interest Amount">I.A</th>
	
	<th style="text-align:center;" title="Principle Amount">P.A</th>
	<th style="text-align:center;" title="Interest Amount">I.A</th>
</tr>

<?php
$qry = date('Y-m-d', strtotime('-1 day', strtotime($_GET['date'])));

## PREVIOUS BALANCE - PA
$qry = $conn->prepare("SELECT sum(a.total_taka) AS `debit_pa`, sum(a.u_total_taka) AS `w_pa` FROM `bank_joma` a WHERE a.`loan_id` = '".$_GET['loan_acc']."' AND a.`joma_date` BETWEEN '2015-01-01' AND '".$pdate."' AND a.byer <> 'Interest' AND a.`on_way` = 'active' ");
$qry->execute();
$pmb_journal = $qry->fetch(PDO::FETCH_ASSOC);
$pmb_dr = round($pmb_journal['debit_pa'] - $pmb_journal['w_pa'],2);

## PREVIOUS BALANCE - IA
$qry = $conn->prepare("SELECT sum(b.total_taka) AS `debit_ia`, sum(b.u_total_taka) AS `w_ia` FROM `bank_joma` b WHERE b.`loan_id` = '".$_GET['loan_acc']."' AND b.`joma_date` BETWEEN '2015-01-01' AND '".$pdate."' AND b.byer = 'Interest' AND b.`on_way` = 'active' ");
$qry->execute();
$pmb_journal2 = $qry->fetch(PDO::FETCH_ASSOC);
$pmb_dr2 = round($pmb_journal2['debit_ia'] - $pmb_journal2['w_ia'],2);
?>

<tr>
	<td colspan="8"> Previous Balance </td>
    <td style="text-align:right;"><b> <?php print number_format($pmb_dr,2,'.',','); ?> </b></td>
	<td style="text-align:right;"><b> <?php print number_format($pmb_dr2,2,'.',','); ?> </b></td>
</tr> 

</thead>


<tbody>                  

<?php
$total_dpa = 0;
$total_dia = 0;

$total_wpa = 0;
$total_wia = 0;

$newtotal = 0;
$newtotal2 = 0;

$qry = $conn->prepare("SELECT
 
a.`bank_id`,
a.`s_b_id`,
a.`loan_id`,
a.`joma_time` AS `joma_time`,
date_format(a.joma_date,'%d-%m-%Y') AS `mdate`,
CONCAT(a.which_form,' / ',a.byer) AS `particular`,

b.`username` AS `username`,

if(a.byer <> 'Interest',a.total_taka,0) AS `debit_pa`,
if(a.byer = 'Interest',a.total_taka,0) AS `debit_ia`,

if(a.byer <> 'Interest',a.u_total_taka,0) AS `w_pa`,
if(a.byer = 'Interest',a.u_total_taka,0) AS `w_ia`

FROM `bank_joma` a JOIN `admins` b ON a.`poster` = b.`id`
	
WHERE a.`loan_id` = '".$_GET['loan_acc']."' AND a.`joma_date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND a.`on_way` = 'active' ORDER BY a.`joma_date` ASC, a.`bank_id` ASC ");
$qry->execute();
$query = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){?>

<tr>
	<td style="text-align:center;"> <?php if($fetch_operator['can_delete'] == '1'){ ?> 
	<a title="Delete" class="btn btn-danger btn-xs" href="javascript:confirmtest('<?php echo $fetch['bank_id']; ?>&s_b_id=<?php echo $fetch['s_b_id']; ?>&loan_acc=<?php echo $fetch['loan_id']; ?>&date=<?php echo $_GET['date']; ?>&to=<?php echo $_GET['to']; ?>');"> <i class="fa fa-trash-o"></i> </a> <?php } ?></td>

	<?php if(!empty($_GET['id']) and $_GET['id'] == $fetch['bank_id']){ ?>
	<td style="color:#008000; font-weight:bold; font-size:18px; text-align:center;">
		<?php echo $fetch['bank_id']; ?></td>
	<?php }else{ ?>
	<td style="text-align:center;"><?php echo $fetch['bank_id']; ?></td>
	<?php } ?>

	<td title="Invoice Created By - <?php echo $fetch['username']; ?> At <?php echo $fetch['joma_time']; ?>" style="text-align:left;"><?php echo $fetch['mdate']; ?></td>

	<td style="text-align:left;"><?php echo $fetch['particular']; ?></td>
	
	<td style="text-align:right;"><?php echo $fetch['debit_pa']; ?></td>
	<td style="text-align:right;"><?php echo $fetch['debit_ia']; ?></td>
	
	<td style="text-align:right;"><?php echo $fetch['w_pa']; ?></td>
	<td style="text-align:right;"><?php echo $fetch['w_ia']; ?></td>

<?php
	if ($fetch['debit_pa'] <> 0){ 
	  $dr = $fetch['debit_pa'];
	  $newdeposit = $dr;
	  $newtotal += $dr;
	  }else{
	  $newdeposit = '';
	  }
   if ($fetch['w_pa'] <> 0){
	  $cr = $fetch['w_pa'];
	  $newwithdrawl = $cr;
	  $newtotal -= $cr;
	  }else{
	  $newwithdrawl = '';
	  }
	  
	  
	  if ($fetch['debit_ia'] <> 0){ 
	  $dr = $fetch['debit_ia'];
	  $newdeposit = $dr;
	  $newtotal2 += $dr;
	  }else{
	  $newdeposit = '';
	  }
   if ($fetch['w_ia'] <> 0){
	  $cr = $fetch['w_ia'];
	  $newwithdrawl = $cr;
	  $newtotal2 -= $cr;
	  }else{
	  $newwithdrawl = '';
	  }
?>

	<td style="text-align:right;"><b> <?php print number_format($newtotal + $pmb_dr,2,'.',','); ?> </b></td>
	<td style="text-align:right;"><b> <?php print number_format($newtotal2 + $pmb_dr2,2,'.',','); ?> </b></td>	
</tr>  


<?php 
$total_dpa +=$fetch['debit_pa'];
$total_dia +=$fetch['debit_ia']; 

$total_wpa +=$fetch['w_pa']; 
$total_wia +=$fetch['w_ia'];

	} // while ?>

<tr>
	<td colspan="4"> <b> TOTAL </b> </td>
    
    <td style="text-align:right;"> <b> <?php print number_format($total_dpa,2,'.',''); ?> </b></td>
    <td style="text-align:right;"> <b> <?php print number_format($total_dia,2,'.',''); ?> </b></td>
	
	<td style="text-align:right;"> <b> <?php print number_format($total_wpa,2,'.',''); ?> </b></td>
    <td style="text-align:right;"> <b> <?php print number_format($total_wia,2,'.',''); ?> </b></td>
	<td colspan=2></td>
</tr>    
   
</tbody>

</table>	



<?php 
}else{ 

// previous balance
$pdate = date('Y-m-d', strtotime('-1 day', strtotime($_GET['date'])));

## PREVIOUS MONTH BALANCE
$qry = $conn->prepare("SELECT sum(`total_taka`) AS `dr`, sum(`u_total_taka`) AS `cr` FROM `bank_joma` WHERE `s_b_id` = '".$_GET['account_name2']."' AND `loan_id`= '0' AND `joma_date` <= '".$pdate."' ");
$qry->execute();
$pmb_journal = $qry->fetch(PDO::FETCH_ASSOC);
$pmb_dr = round($pmb_journal['dr'] - $pmb_journal['cr'],2);
?> 	

<table id="cart_table" class="table table-hover table-condensed table-striped table-bordered">

<thead>
<tr>
	<th style="text-align:center;"> Action </th>
	<th style="text-align:center;"> Inv </th>
	<th style="text-align:center;"> Date</th>
	<th style="text-align:center;"> Particular </th>
	<th style="text-align:center;"> Debit </th>
	<th style="text-align:center;"> Withdraw </th>
	<th style="text-align:center;"> Balance </th>
</tr>
</thead>

<tbody>                  
<tr>
	<td colspan="6"> Previous Balance </td>
	<td style="text-align:right;"><b> <?php print number_format($pmb_dr,2,'.',','); ?> </b></td>
</tr> 

<?php
$net_joma = 0;
$net_uttolon = 0;
$newtotal = 0;

// date group
$date_qry = $conn->prepare("SELECT joma_date FROM bank_joma WHERE `s_b_id` = '".$_GET['account_name2']."' AND `loan_id` = '0' AND `joma_date` BETWEEN '".$_GET['date']."' AND '".$_GET['to']."' AND `on_way` = 'active' GROUP BY joma_date ORDER BY joma_date ASC");
$date_qry->execute();
$date_result = $date_qry->fetchAll(PDO::FETCH_ASSOC);
foreach($date_result AS $fetch_date_result){

// breakdown
$total_joma = 0;
$total_uttolon = 0;

$qry = $conn->prepare("SELECT
 
	a.*,
	b.`username` AS `username`,
	a.`joma_time` AS `joma_time`,
	date_format(a.`joma_date`,'%d-%m-%Y') AS `mdate`,
	CONCAT(IFNULL(CONCAT(c.`name`,' - ',c.`address`),a.`which_form`),' / ',a.`byer`) AS `particular` 

FROM `bank_joma` a 
LEFT JOIN `admins` b ON (a.`poster` = b.`id`) 
LEFT JOIN `customer_setup` c ON (a.`prodan` = c.`id`) 
	
WHERE a.`s_b_id` = '".$_GET['account_name2']."' AND a.`loan_id` = '0' AND a.`joma_date` = '".$fetch_date_result['joma_date']."' AND a.`on_way` = 'active' ORDER BY a.`joma_date` ASC, a.`bank_id` ASC ");
$qry->execute();
$query = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){
?>

<tr>
	<td style="text-align:center;"> <?php if($fetch_operator['can_delete'] == '1'){ ?> 
	<a title="Delete" class="btn btn-danger btn-xs" href="javascript:confirmtest('<?php echo $fetch['bank_id']; ?>&s_b_id=<?php echo $fetch['s_b_id']; ?>&loan_acc=<?php echo $fetch['loan_id']; ?>&date=<?php echo $_GET['date']; ?>&to=<?php echo $_GET['to']; ?>');"> <i class="fa fa-trash-o"></i> </a> <?php } ?></td>

	<?php if(!empty($_GET['id']) and $_GET['id'] == $fetch['bank_id']){ ?>
	<td style="color:#008000; font-weight:bold; font-size:18px; text-align:center;">
		<?php echo $fetch['bank_id']; ?></td>
	<?php }else{ ?>
	<td style="text-align:center;"><?php echo $fetch['bank_id']; ?></td>
	<?php } ?>

	<td title="Invoice Created By - <?php echo $fetch['username']; ?> At <?php echo $fetch['joma_time']; ?>" style="text-align:left;"><?php echo $fetch['mdate']; ?></td>

	<td style="text-align:left;"><?php echo $fetch['particular']; ?></td>
	<td style="text-align:right;"><?php echo number_format($fetch['total_taka'],2,'.',','); ?></td>
	<td style="text-align:right;"><?php echo number_format($fetch['u_total_taka'],2,'.',','); ?></td>

<?php
	if ($fetch['total_taka'] <> 0){ 
		  $dr = $fetch['total_taka'];
		  $newdeposit = $dr;
		  $newtotal += $dr;
	}else{
		  $newdeposit = '';
	}
	if ($fetch['u_total_taka'] <> 0){
		  $cr = $fetch['u_total_taka'];
		  $newwithdrawl = $cr;
		  $newtotal -= $cr;
	}else{
		  $newwithdrawl = '';
	}
?>

	<td style="text-align:right;"><b> <?php print number_format($newtotal + $pmb_dr,2,'.',','); ?> </b></td>
</tr>  

<?php 
$total_joma +=$fetch['total_taka'];
$total_uttolon +=$fetch['u_total_taka'];

} // while 
?>

<tr>
	<td colspan="4" style="text-align:right;"><b><?php echo $fetch['mdate']; ?> Total</b></td>
	<td style="text-align:right;"><b> <?php print number_format($total_joma,2,'.',','); ?> </b></td>
    <td style="text-align:right;"><b> <?php print number_format($total_uttolon,2,'.',','); ?> </b></td>
	<td></td>
</tr>

<?php 
$net_joma +=$total_joma;
$net_uttolon +=$total_uttolon;

} // while 
?>

<tr>
	<td colspan="7"></td>
</tr>

<tr>
	<td colspan="4" style="text-align:right;"><b>Net Total</b></td>
	<td style="text-align:right;"> <b> <?php print number_format($net_joma,2,'.',','); ?> </b></td>
    <td style="text-align:right;"> <b> <?php print number_format($net_uttolon,2,'.',','); ?> </b></td>
	<td></td>
</tr>
</tbody>
</table>

<?php } ?>

</div>

<input type="button" class="btn btn-warning" onClick="printDiv('printableArea')" value="Print This Report" />

<?php } // FIRST IF ?>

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