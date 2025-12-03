<?php
require_once('auth.php');
include('db.php');
?>

<select name="p_id_cost_name" id="p_id_cost_name" class="form-control input-sm">

	<option value="">--- Select One ---</option>
					
<?php 
$qry = $conn->prepare("SELECT * FROM `other_co_in_setup` WHERE `subject_name` = '$_GET[o_cost_ledger_id]' ORDER BY `c_name` ASC ");
$qry->execute();
$query=$qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){

echo "<option value=\"$fetch[id]\"> $fetch[c_name],$fetch[address] (ID: $fetch[id]) </option>";
	
	}
?>		

</select>
