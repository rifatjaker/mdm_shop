<?php
require_once('auth.php');
include("db.php");
include("header.php");
include("function.php");
?>

<body>
<div class="container">

<?php 
if(!empty($_POST['submit']) && $_POST['submit']=='Update Now'){

	$qry = $conn->prepare("UPDATE `shabek_cash` 
	SET 
		`cash` = '".$_POST['cash']."', 
		`back_date` = '".$_POST['back_date']."', 
		`cash_date` = '".$_POST['cash_date']."' 
		
	WHERE `cash_id` = '".$_POST['cash_id']."' ");
	$qry->execute();
?>

<script>
	alert("Previous Cash Back Date Is Success");	
	window.location="cash_report_details.php?date=<?php print $_POST['cash_date']; ?>";
</script>

<?php
	} // if brace 
?>

<fieldset>
<legend> Previous Cash (Back Date) </legend>

<form action="pc_update.php" method="post">

<input type="hidden" name="cash_id" value="<?php print $_GET['cash_id']; ?>" />
<input type="hidden" name="cash_date" value="<?php print $_GET['cash_date']; ?>" />
<input type="hidden" name="date" value="<?php print $_GET['date']; ?>" />

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
	<td align="right">Amount: </td>
	<td><input required type="text" name="cash" class="form-control input-sm" value="<?php print $_GET['cash']; ?>" /></td>
</tr>

<tr>
	<td align="right">Transfer From: </td>
	<td><input required type="date" name="back_date" class="form-control input-sm" value="<?php print $_GET['date']; ?>"> </td>
</tr>	

<tr>
	<td align="right">Transfer To: </td>
	<td><input required type="date" name="cash_date" class="form-control input-sm" value="<?php print $_GET['cash_date']; ?>"> </td>

	<td><input type="submit" name="submit" class="btn btn-success" value="Update Now" /> </td>
</tr>	

</table>

</form>

</fieldset>

<?php include("footer.php"); ?>  
 
</div>
    
</body>
</html>
