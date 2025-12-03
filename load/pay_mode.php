<?php
require_once('../auth.php');
include("../db.php");

if($_GET['pay_mode_q']){ 

$exp = explode("@",$_GET['pay_mode_q']);

	if($exp[0]=='By Bank'){
		include("pay_by_bank.php");
	}else if($exp[0]=='By Cash'){
		echo "<center><font color=red> Now It Is Cash Transaction </font></center>";
	}else if($exp[0]=='By Challan Sales'){
?>

<table class="table table-hover table-condensed table-striped table-bordered">

<tr>
  <th>মহাজনের চালান </th>
  <td><select required class="form-control input-sm select2" onchange="fn_challan_info();" style="width:100%" id="order_challan" name="order_challan">
			<option value=""> সিলেক্ট করুন </option>
	<?php
		$qry_challan_no = $conn->prepare("SELECT A.`challan_no`, date_format(A.`date`,'%d-%m-%Y') AS `challan_date`, B.`product_name` FROM `supplier_challan` A JOIN `product_setup` B ON (A.`product_id` = B.`id`) WHERE A.`challan_status` = 'active' GROUP BY A.`challan_no` ORDER BY A.`challan_no` ASC");
		$qry_challan_no->execute();
		$fetch_challan_list = $qry_challan_no->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_challan_list AS $result_challan_list){  
		?>
			<option <?php if($order_challan==$result_challan_list['challan_no']){ ?> selected <?php } ?> value="<?php print $result_challan_list['challan_no']; ?>"> <?php print "$result_challan_list[challan_no]"; ?> (<?php print "$result_challan_list[challan_date]"; ?>) (<?php print "$result_challan_list[product_name]"; ?>)</option>
	<?php } ?>			
	</select></td>
</tr> 

<tr>
	<th>মহাজনের নাম</th>
	<td colspan=3 id="supplier_load"><select required class="form-control input-sm select2" style="width:100%" id="supplier_id" name="supplier_id">
			<option value=""> সিলেক্ট করুন </option>			
	</select></td>
</tr>             

<tr>
	<th>ট্রান্সপোর্টের নাম</th>
	<td colspan=3 id="transport_load"><select required class="form-control input-sm select2" style="width:100%" id="transport_id" name="transport_id">
		<option value=""> সিলেক্ট করুন </option>			
	</select></td>
</tr> 

<tr>
  <th> পণ্যের নাম </th>
  <td colspan=3 id="product_load"><select required class="form-control input-sm select2" style="width:100%" id="product_id" name="product_id">
		<option value=""> সিলেক্ট করুন </option>
	</select></td>
</tr>				

<tr>
	<th>অর্ডার সংখ্যা  </th>
	<td><div class="input-group"><span class="input-group-addon">বস্তা</span><input readonly type="number" name="order_quantity" id="order_quantity" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>

	<th>রিসিভড সংখ্যা  </th>
	<td><div class="input-group"><span class="input-group-addon">বস্তা</span><input readonly type="number" name="receive_quantity" id="receive_quantity" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<tr>
	<th>অর্ডার ওজন </th>
	<td><div class="input-group"><span class="input-group-addon">কেজি</span><input readonly type="number" name="order_weight" id="order_weight" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>

	<th>রিসিভড ওজন </th>
	<td><div class="input-group"><span class="input-group-addon">কেজি</span><input readonly type="number" name="receive_weight" id="receive_weight" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<tr>
	<th>ব্যালান্স সংখ্যা</th>
	<td><div class="input-group"><span class="input-group-addon">বস্তা</span><input readonly type="number" name="previous_quantity" id="previous_quantity" value="" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
	
	<th>ব্যালান্স ওজন</th>
	<td><div class="input-group"><span class="input-group-addon">কেজি</span><input readonly type="number" name="previous_weight" id="previous_weight" value="" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<tr>	
	<th>চালান মূল্য</th>
	<td><div class="input-group"><span class="input-group-addon">প্রতি কেজি</span><input readonly type="number" name="challan_rate" id="challan_rate" value="" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<tr>
  <th>বিক্রয় সংখ্যা</th>
  <td><div class="input-group"><span class="input-group-addon">বস্তা</span><input required type="number" name="quantity" id="quantity" value="" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>

  <th>বিক্রয় ওজন</th>
  <td><div class="input-group"><span class="input-group-addon">কেজি</span><input required type="number" name="weight" id="weight" onkeyup="stock_check()" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

</table>	
	
<?php		
	}
	
} // close if
?>	