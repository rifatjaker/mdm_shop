<?php
require_once('../auth.php');
include("../db.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>PAY MODE</title>
</head>

<body>

<table class="table table-hover table-condensed table-striped table-bordered">

<?php
$exp=explode("@",$_GET['pay_mode_q']); // PAY MODE @ NO CHEQUE

if($exp[1]=='no_cheque'){ ?>

<tr>		
	<th> Branch: </th>
	<td><select required  class="form-control input-sm" name="brance" id="brance" onChange="bank_debit4(this.value+'@'+'no_cheque');">

		<option value="">--- Select One ---</option>

			<?php 
				$sql = $conn->prepare("SELECT `bank_branch` FROM `bank_setup` GROUP BY `bank_branch` ORDER BY `bank_branch` ASC ");
				$sql->execute();
				$select_branch = $sql->fetchAll(PDO::FETCH_ASSOC);	
				foreach($select_branch AS $fetch){
			?>
				<option value="<?php echo $fetch['bank_branch']; ?>"> <?php echo $fetch['bank_branch']; ?> </option>
			<?php }// WHILE	?>
			
			</select> </td>

	<th> Bank Name: </th>
	<td><div id="load_branch"><select required class="form-control input-sm" name="joma_bank_name" id="joma_bank_name">
	
		<option value="">--- Select One ---</option>

		</select></div> </td>
</tr>

<tr>
	<th> A/c Name: </th>
	<td><div id="load_account_name"><select required class="form-control input-sm" name="account_name" id="account_name">

			<option value="">--- Select One ---</option>

		</select></div> </td>

	<th>Balance: </th>
	<td><div id="load_account_balance"> <input READONLY class="form-control input-sm" type="text" name="bjoma2" id="bjoma2" size="12" /></div></td>
</tr>



<!-- CHEQUE TRANSECTION -->



<?php }else{ ?>


<tr>
	<td align="right">Branch: </td>
	<td><select required name="brance2" id="brance2" onChange="bank_debit4(this.value+'@'+'cheque');">

		<option value="">--- Select One ---</option>

			<?php 
				$sql = $conn->prepare("SELECT `bank_branch` FROM `bank_setup` GROUP BY `bank_branch` ORDER BY `bank_branch` ASC ");
				$sql->execute();
				$select_branch = $sql->fetchAll(PDO::FETCH_ASSOC);	
				foreach($select_branch AS $fetch){
			?>
				<option value="<?php echo $fetch['bank_branch']; ?>"> <?php echo $fetch['bank_branch']; ?> </option>
			<?php }// WHILE	?>
			
		</select> </td>

	<td align="right">Bank Name:</td>
	<td><div id="load_branch" style="height:40px;"><select required name="joma_bank_name2" id="joma_bank_name2">
	
		<option value="">--- Select One ---</option>

	</select></div></td>
</tr>

<tr>
	<td align="right">A/c Name:</td>
	<td><div id="load_account_name" style="height:40px;"><select required name="acount_name2" id="acount_name2">

		<option value="">--- Select One ---</option>

	</select></div></td>

</tr>

<tr>
	<td align="right">Balance:</td>
	<td colspan="3"><div id="load_account_number"><input READONLY title="Balance" type="text" name="bjoma2" id="bjoma2" size="12" style="color:#FF0000;" /></div></td>
</tr>

<?php } ?>

</table>

</body>
</html>
