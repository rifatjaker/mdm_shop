<?php
require_once('../auth.php');
include("../db.php");
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>
<body>

<?php
if(!empty($_GET['bank_branch'])){
$exp = explode("@",$_GET['bank_branch']); // BRANCH @ NO CHEQUE

if($exp[1]=='no_cheque'){
?>

<select required class="form-control input-sm" name="joma_bank_name" id="joma_bank_name" onChange="bank_debit5(this.value+'@'+'no_cheque');">

	<option value="">--- Select One ---</option>

<?php
$sql = $conn->prepare("SELECT `bank_name` FROM `bank_setup` WHERE `bank_branch` = '".$exp[0]."' GROUP BY `bank_name` ORDER BY `bank_name` ASC ");	
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($select_item AS $fetch){		

echo "<option value=\"$fetch[bank_name]\"> $fetch[bank_name] </option>";

	} //close while brace	
?>

</select> 

<?php
	
	}else{ ?>
    
<select required class="form-control input-sm" name="joma_bank_name" id="joma_bank_name" onChange="bank_debit5(this.value);">

	<option value="">--- Select One ---</option>

<?php
$sql = $conn->prepare("SELECT `bank_name` FROM `bank_setup` WHERE `bank_branch` = '".$exp[0]."' GROUP BY `bank_name` ORDER BY `bank_name` ASC ");	
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($select_item AS $fetch){		

echo "<option value=\"$fetch[bank_name]\"> $fetch[bank_name] </option>";

	} //close while brace	
?>

</select>    
	
<?php	} // ELSE
	
exit(); } //close if brace 
	
## ACCOUNT NAME
		
if(!empty($_GET['bank_name_id'])){
$exp = explode("@",$_GET['bank_name_id']); // BANK ID @ NO CHEQUE

if($exp[1]=='no_cheque'){
?>

<select required class="form-control input-sm" name="account_name" id="account_name" onChange="bank_debit6(this.value+'@'+'no_cheque'+'@'+'general_acc');">

	<option value="">--- Select One ---</option>
	
<?php	
$sql = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_name` = '".$exp[0]."' ORDER BY `accounter_name` ASC ");	
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($select_item AS $fetch){	

echo "<option value=\"$fetch[bank_id]\"> $fetch[accounter_name] - $fetch[account_no] </option>";

	} //close while brace	
?>

</select>

<select class="form-control input-sm" style="font-weight:bold;" name="loan_acc2" id="loan_acc2" onChange="bank_debit6(this.value+'@'+'no_cheque'+'@'+'loan_acc');">

	<option value="">--- Select Loan A/c ---</option>
	
<?php	
$sql = $conn->prepare("SELECT A.* FROM `bank_loan_info` A JOIN `bank_setup` B ON (A.`bank_pk_id` = B.`bank_id`) WHERE B.`bank_name` = '".$exp[0]."' ORDER BY A.`ac_no` ASC ");	
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($select_item AS $fetch){

echo "<option value=\"$fetch[id]\"> $fetch[ac_no] - $fetch[loan_type] </option>";

	} //close while brace	
?>

</select>

<?php }else{ ?>
	
<select required class="form-control input-sm" name="account_name" id="account_name" onChange="bank_debit6(this.value);">

	<option value="">--- Select One ---</option>
	
<?php	
$sql = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '".$exp[0]."' ORDER BY `accounter_name` ASC ");	
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($select_item AS $fetch){	

echo "<option value=\"$fetch[bank_id]\"> $fetch[accounter_name] - $fetch[account_no] </option>";

	} //close while brace	
?>

</select>
	
<?php 	} // ELSE

   	 exit(); } //close if brace		

	 
## ACCOUNT BALANCE		
if(!empty($_GET['bank_account_id'])){
$exp = explode("@",$_GET['bank_account_id']); // BANK ID @ NO CHEQUE

if($exp[1]=='no_cheque'){

if($exp[2]=='loan_acc'){
	
	$sql = $conn->prepare("SELECT sum(`total_taka`) AS `total_taka`, sum(`u_total_taka`) AS `u_total_taka` FROM `bank_joma` WHERE `loan_id` = '".$exp[0]."' AND `loan_id` <> '0' AND `on_way` = 'active' ");
	$sql->execute();
	$fetch_jamount = $sql->fetch(PDO::FETCH_ASSOC);

}else{
	
	$sql = $conn->prepare("SELECT sum(`total_taka`) AS `total_taka`, sum(`u_total_taka`) AS `u_total_taka` FROM `bank_joma` WHERE `s_b_id` = '".$exp[0]."' AND `on_way` = 'active' AND `loan_id` = '0' ");
	$sql->execute();
	$fetch_jamount = $sql->fetch(PDO::FETCH_ASSOC);
	
}
	
$total_joma = number_format($fetch_jamount['total_taka'] - $fetch_jamount['u_total_taka'],2,'.','');
?>
	
<input READONLY class="form-control input-sm" type="text" name="bjoma2" value="<?php echo $total_joma; ?>">

<?php }else{

$sql = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '".$exp[0]."' ");
$sql->execute();
$fetch = $sql->fetch(PDO::FETCH_ASSOC);

$sql = $conn->prepare("SELECT sum(`total_taka`), sum(`u_total_taka`) FROM `bank_joma` WHERE `s_b_id` = '".$exp[0]."' AND `on_way` = 'active' ");
$sql->execute();
$fetch_jamount = $sql->fetch(PDO::FETCH_ASSOC);

if($fetch['acc_cat'] == 'CC'){
	$total_joma = number_format($fetch_jamount[1] - $fetch_jamount[0],2,'.','');
}else{
	$total_joma = number_format($fetch_jamount[0] - $fetch_jamount[1],2,'.','');
}
?>
	
<input READONLY class="form-control input-sm" <?php if($fetch['acc_cat'] == 'CC'){ ?> style="color:red;" <?php }else{ ?> style="width:200px;" <?php } ?> type="text" name="bjoma2" value="<?php echo $total_joma; ?>">

Cheque No: <select required class="form-control input-sm" name="cheque_no" id="cheque_no">

		<option value="">--- Select One ---</option>
	
<?php	
$sql = $conn->prepare("SELECT `start`,`end` FROM `cheque_book_setup` WHERE `bank_id` = '$exp[0]' ORDER BY `bank_id` ASC ");
$sql->execute();
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);
foreach($select_item AS $fetch_cheque){	

#############################
for($i=$fetch_cheque['start']; $i<=$fetch_cheque['end']; $i++){

$sql = $conn->prepare("SELECT `withdraw_check` FROM `bank_joma` WHERE `s_b_id` = '$exp[0]' AND `withdraw_check` = '$i' ORDER BY `withdraw_check` ASC");
$sql->execute();
$result_bank_withdraw = $sql->fetch(PDO::FETCH_ASSOC);

if($result_bank_withdraw['withdraw_check'] == $i){
	}else{
echo "<option value=\"$i\"> $i </option>";	$no_pages +=count($i);
	}	

	} // FOR
	
	
## END	
	
	
	} // WHILE	
?>

</select> Net Pages: <input type="text" class="form-control input-sm" READONLY name="pages" id="pages" size="5" value="<?php echo $no_pages; ?>">

<?php

	} // ELSE
	
	exit(); } //close if brace	
?>
		
</body>
</html>