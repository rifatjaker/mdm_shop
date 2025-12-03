<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<?php include("header.php"); ?>
<html>
<body id="body_event" class="hold-transition skin-blue sidebar-collapse sidebar-mini">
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
            <a href="transport_challan.php"> ট্রান্সপোর্ট চালান </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> হোম পেইজ </a></li>
        <li class="active"> ট্রান্সপোর্ট চালান</li>
      </ol>
    </section>

<style>
#table tr td { border:1px solid #CCCCCC; !important; vertical-align: middle; }
#table tr th { border:1px solid #CCCCCC; !important; vertical-align: middle; }
.table tr th { font-size:11px; font-family:verdana; font-weight:bold; vertical-align: middle; }
.table tr td { font-size:12px; font-family:verdana; font-weight:normal; vertical-align: middle; }
</style>	
	
<!-- Main content -->
<section class="content">
  <div class="box" id="load_cart_list">
	<div class="box-header">
	  <h3 class="box-title">ADD CART</h3>
	</div>
	<!-- /.box-header -->
	<div class="box-body">
	<div class="table-responsive">
	 <?php include("list_transport_challan.php");?>
   </div>
	</div>
	<!-- /.box-body -->
  </div>
	

<script>
// Add cart
function transport_cart(){
	
	//get the VALUE FOR EDIT
	var pre_id = $('#pre_id').val(); // only for edit
	var previous_challan = $('#previous_challan').val(); // only for edit
	var order_challan = $('#order_challan').val();
	var supplier_id = $('#supplier_id').val();
	var transport_id = $('#transport_id').val();
	var product_id = $('#product_id').val();
	var previous_quantity = $('#previous_quantity').val();
	var previous_weight = $('#previous_weight').val();
	var quantity = $('#quantity').val();
	var weight = $('#weight').val();
	var challan_date = $('#t_date').val();
	var challan_rate = $('#challan_rate').val();

	// VALIDATION	
	if(order_challan==''){ alert("Please Select : মহাজনের চালান"); $('#order_challan').focus(); return false; }
	if(supplier_id==''){ alert("Please Select : মহাজনের নাম "); $('#supplier_id').focus(); return false; }
	if(transport_id==''){ alert("Please Select : ট্রান্সপোর্ট নাম "); $('#transport_id').focus(); return false; }
	if(product_id==''){ alert("Please Select : পণ্যের নাম "); $('#product_id').focus(); return false; }
	if(quantity==''){ alert("Please Entry : সংখ্যা "); $('#quantity').focus(); return false; }
	if(weight==''){ alert("Please Entry : ওজন "); $('#weight').focus(); return false; }
	if(challan_date==''){ alert("Please Entry : তারিখ "); $('#date').focus(); return false; }

	if(parseFloat(previous_weight) < parseFloat(weight)) { 
		alert("Sorry !! আপনার রিসিভ ওজন বর্তমান ব্যালেন্স ওজন থেকে বেশি"); 
		$('#weight').focus(); return false; 
	}
		
	// BEFORE RESPONSE
	$('#submit').val('Please Wait...');
	document.getElementById('submit').disabled=true;

	//use ajax to run the check
	$.post("action_transport_challan.php", {pre_id: pre_id,transport_id: transport_id,product_id: product_id,previous_quantity: previous_quantity,previous_weight: previous_weight,quantity: quantity,weight:weight,challan_date: challan_date,supplier_id: supplier_id,order_challan: order_challan, duplicate_supplier: <?php if(!empty($_SESSION['supplier_id'])){ print $_SESSION['supplier_id']; }else{ print "0"; } ?>,challan_rate: challan_rate},
	function(result){
		
		if(result == 1){ 
		
			alert("add cart is :: Success !!");
			//Form Value Clear
			$('#quantity').val('');
			$('#weight').val('');
			$('#submit').val('Save Data');
			document.getElementById('submit').disabled=false;
			document.getElementById('load_cart_list').innerHTML = 'Loading.....';
			$("#load_cart_list").load("list_transport_challan.php?previous_challan="+previous_challan+"&id="+pre_id,function(){ $("example2").DataTable(); });
			
		}else if(result == 2){ 
		
			//alert(result);
			alert("Cart update is :: Success !!");
			$('#submit').val('Update Data');
			document.getElementById('submit').disabled=false;
			document.getElementById('load_cart_list').innerHTML = 'Loading.....';
			$("#load_cart_list").load("list_transport_challan.php?previous_challan="+previous_challan+"&id="+pre_id,function(){ $("example2").DataTable(); });
			
		}else if(result == 3){
			
			alert("Sorry !! Form Save Failed for ambigious supplier.");
			window.location.reload();
			
		}else{
			alert(result);
		}
		
	});
}


// DELETE CART
function delete_transport_cart(delete_id,info,previous_challan,order_challan){
var x = window.confirm("Are you sure to delete Transporter ( " + info + " ) ?");
if(x){
//use ajax to run the check
$.post("action_transport_challan.php", { delete_id: delete_id,order_challan: order_challan },
function(result){
	if(result == 5){ //alert(result);
		alert("DELETE is :: Success !!");
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_transport_challan.php?previous_challan="+previous_challan,function(){ $("example2").DataTable(); });
	}else{
		alert(result);
	}
});
}else{
	// do nothing
}
}

// LOAD AUTO INV
function fn_auto_inv(){
	document.getElementById('challan_no').value = 'Loading...';
	//use ajax to run the check
	$.post("json_value.php", { inv_for: 'transport_challan' },
	function(result){
		document.getElementById('challan_no').value = result['inv'];
	});
}

// FINAL DELIVERY
function final_delivery_cart(){
	
	//get the VALUE
	var previous_challan = $('#previous_challan').val();
	var challan_no = $('#challan_no').val();
	var truck_no = $('#truck_no').val();
	var driver = $('#driver').val();
	var delivery = $('#delivery').val();
	var scale = $('#scale').val();
	var rent = $('#rent').val();
	var godown = $('#godown').val();
	var scale_weight = $('#scale_weight').val();

	// VALIDATION	
	if(challan_no==''){ alert("Please Enter : চালান নং"); $('#challan_no').focus(); return false; }
	if(truck_no==''){ alert("Please Enter : ট্রাক নং"); $('#truck_no').focus(); return false; }
	if(driver==''){ alert("Please Enter : ড্রাইভারের নাম"); $('#driver').focus(); return false; }
	if(delivery==''){ alert("Please Enter : ডেলিভারী"); $('#delivery').focus(); return false; }
	if(scale==''){ alert("Please Enter : স্কেল ভাড়া"); $('#scale').focus(); return false; }
	if(rent==''){ alert("Please Enter : ট্রাক ভাড়া"); $('#rent').focus(); return false; }
	if(scale_weight==''){ alert("Please Enter : স্কেল ওজন"); $('#scale_weight').focus(); return false; }
	if(godown==''){ alert("Please Select : গোডাউনে নাম "); $('#godown').focus(); return false; }

	// BEFORE RESPONSE
	$('#submit2').val('Please Wait...');
	document.getElementById('submit2').disabled=true;

	//use ajax to run the check
	$.post("action_transport_challan.php", { Final: 'yes',challan_no: challan_no,truck_no: truck_no,driver: driver,delivery: delivery,scale: scale,rent: rent,godown: godown, scale_weight: scale_weight, previous_challan: previous_challan },
	function(result){
		if(result == 4){
			
			alert("Add card final is :: Success !!");
			
			//Form Value Clear
			$('#submit2').val('Final Now');
			document.getElementById('submit2').disabled=false;
			document.getElementById('load_cart_list').innerHTML = 'Loading.....';
			$("#load_cart_list").load("list_transport_challan.php");
			fn_auto_inv();
			window.open('transport_challan_print.php?inv='+challan_no,'Transport Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
			window.location="transport_challan.php";
			
		}else if(result == 6){
			
			alert("Sorry !!  Cart Is Empty.");
			$('#submit2').val('Final Now');
			document.getElementById('submit2').disabled=false;
			
		}else{
			alert(result);
		}
	});
} 
</script>	
	
	
	
<!-- SELECT2 EXAMPLE -->
<div class="box box-default">

<?php
if(!empty($_GET['id'])){
	$query = $conn->prepare("SELECT * FROM `transport_challan` WHERE `id` = '".$_GET['id']."' "); 
	$query->execute();
	$fetch_list = $query->fetch(PDO::FETCH_ASSOC);
}
?>
	  
<!-- /.box-header -->
<div class="box-body">
<div class="row">
<div class="col-md-12">
<div class="table-responsive">

<input type="hidden" name="pre_id" id="pre_id" value="<?php if(!empty($_GET['id'])){ print $_GET['id']; } ?>">
<input type="hidden" name="previous_challan" id="previous_challan" value="<?php if(!empty($_GET['previous_challan'])){ print $_GET['previous_challan']; } ?>">

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tbody>

<?php
	if(!empty($fetch_list['order_challan'])){
		$order_challan = addslashes($fetch_list['order_challan']);
	}elseif(!empty($_POST['order_challan'])){
		$order_challan = addslashes($_POST['order_challan']);
	}else{
		$order_challan = '';
	}
?>

<script>

<?php
if(!empty($_GET['id'])){
?>	
document.getElementById("body_event").onload = function() {fn_challan_info('<?php print $order_challan; ?>')};
<?php
	}
?>

// challan_info
function fn_challan_info(){
	var order_challan = $('#order_challan').val();
	// before load
	document.getElementById('supplier_load').innerHTML = 'loading...';
	document.getElementById('transport_load').innerHTML = 'loading...';
	document.getElementById('product_load').innerHTML = 'loading...';
	document.getElementById('own_transport_load').innerHTML = 'loading...';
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
		document.getElementById('own_transport_load').innerHTML = result['own_truck_no'];
		document.getElementById('per_bag_weight').value = result['per_bag_weight'];
	});
}
</script>
	
<tr>
  <th>মহাজনের চালান</th>
  <td colspan="3"><select required class="form-control input-sm select2" onchange="fn_challan_info();" style="width:100%" id="order_challan" name="order_challan">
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

<?php
	if(!empty($fetch_list['supplier_id'])){
		$supplier_id = addslashes($fetch_list['supplier_id']);
	}elseif(!empty($_POST['supplier_id'])){
		$supplier_id = addslashes($_POST['supplier_id']);
	}else{
		$supplier_id = '';
	}
?>
	
<tr>
	<th>মহাজনের নাম</th>
	<td colspan=3 id="supplier_load"><select required class="form-control input-sm select2" style="width:100%" id="supplier_id" name="supplier_id">
			<option value=""> সিলেক্ট করুন </option>
	<?php
		$qry_supplier = $conn->prepare("SELECT * FROM `supplier_setup` ORDER BY `name` ASC");
		$qry_supplier->execute();
		$fetch_supplier_list = $qry_supplier->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_supplier_list AS $result_supplier){  
		?>
			<option <?php if($supplier_id==$result_supplier['id']){ ?> selected <?php } ?> value="<?php print $result_supplier['id']; ?>"> <?php print "$result_supplier[name] - $result_supplier[mobile_no]"; ?> </option>
	<?php } ?>			
	</select></td>
</tr>             

<?php
	if(!empty($fetch_list['transport_id'])){
		$transport_id = addslashes($fetch_list['transport_id']);
	}elseif(!empty($_POST['transport_id'])){
		$transport_id = addslashes($_POST['transport_id']);
	}else{
		$transport_id = '';
	}
?>
	
<tr>
	<th>ট্রান্সপোর্টের নাম</th>
	<td colspan=3 id="transport_load"><select required class="form-control input-sm select2" style="width:100%" id="transport_id" name="transport_id">
		<option value=""> সিলেক্ট করুন </option>
	<?php
		$qry_tr = $conn->prepare("SELECT * FROM `transport_setup` ORDER BY `company_name` ASC");
		$qry_tr->execute();
		$fetch_tr_list = $qry_tr->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_tr_list AS $result_transport){  
	?>
		<option <?php if($transport_id==$result_transport['id']){ ?> selected <?php } ?> value="<?php print $result_transport['id']; ?>"> <?php print "$result_transport[company_name] - $result_transport[proprietor_name]"; ?> </option>
	<?php } ?>			
	</select></td>
</tr> 

<script>
function fn_its_hair_truck(){
	var transport = document.getElementById('transport_id').value;
	if(transport == '15'){
		if(document.getElementById('vehicle_type').checked == true){
			document.getElementById('own_transport_load').innerHTML = '<input type="text" name="truck_no" id="truck_no" value="" class="form-control input-sm">';
		}else{
			fn_challan_info(); // callback
		}
	}else{
		alert("Sorry ! only applicable for BS Transport");
		document.getElementById('vehicle_type').checked = false;
	}	
}
</script>

<tr>
	<th style="color:red;" colspan=4>এটা কি আপনার ভাড়া ট্রাক? <input type="checkbox" id="vehicle_type" value="1" onclick="fn_its_hair_truck();"></th>
</tr>            

<?php
	if(!empty($fetch_list['product_id'])){
		$product_id = addslashes($fetch_list['product_id']);
	}elseif(!empty($_POST['product_id'])){
		$product_id = addslashes($_POST['product_id']);
	}else{
		$product_id = '';
	}
?>

<tr>
  <th> পণ্যের নাম </th>
  <td colspan=3 id="product_load"><select required class="form-control input-sm select2" style="width:100%" id="product_id" name="product_id">
		<option value=""> সিলেক্ট করুন </option>
<?php
	$qry_product = $conn->prepare("SELECT * FROM `product_setup` WHERE `product_type`='কাঁচামাল পণ্য'");
	$qry_product->execute();
	$fetch_product_list = $qry_product->fetchAll(PDO::FETCH_ASSOC);
	foreach($fetch_product_list AS $result_product){  
	?>
		<option <?php if($product_id==$result_product['id']){ ?> selected <?php } ?> value="<?php print $result_product['id']; ?>"> <?php print "$result_product[product_name]"; ?> </option>
<?php } ?>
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

<?php
	if(!empty($fetch_list['previous_quantity'])){
		$previous_quantity = addslashes($fetch_list['previous_quantity']);
	}elseif(!empty($_POST['previous_quantity'])){
		$previous_quantity = addslashes($_POST['previous_quantity']);
	}else{
		$previous_quantity = '';
	}
?>

<tr>
	<th>ব্যালান্স সংখ্যা</th>
	<td><div class="input-group"><span class="input-group-addon">বস্তা</span><input readonly type="number" name="previous_quantity" id="previous_quantity" value="<?php print $previous_quantity; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
	
<?php
	if(!empty($fetch_list['previous_weight'])){
		$previous_weight = addslashes($fetch_list['previous_weight']);
	}elseif(!empty($_POST['previous_weight'])){
		$previous_weight = addslashes($_POST['previous_weight']);
	}else{
		$previous_weight = '';
	}
?>	
	
	<th>ব্যালান্স ওজন</th>
	<td><div class="input-group"><span class="input-group-addon">কেজি</span><input readonly type="number" name="previous_weight" id="previous_weight" value="<?php print $previous_weight; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<tr>	
	<th>চালান মূল্য</th>
	<td><div class="input-group"><span class="input-group-addon">প্রতি কেজি</span><input readonly type="number" name="challan_rate" id="challan_rate" value="" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
	
	<th>প্রতি বস্তা</th>
	<td><div class="input-group"><span class="input-group-addon">কেজি</span><input readonly type="number" name="per_bag_weight" id="per_bag_weight" value="" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<?php
	if(!empty($fetch_list['weight'])){
		$weight = addslashes($fetch_list['weight']);
	}elseif(!empty($_POST['weight'])){
		$weight = addslashes($_POST['weight']);
	}else{
		$weight = '';
	}
?>

<script>
function fn_per_kg_bag(){
	var per_bag_weight = $("#per_bag_weight").val();
	var weight = $("#weight").val();
	var quantity = (parseFloat(weight) / parseFloat(per_bag_weight)).toFixed(2);
	$("#quantity").val(quantity);
}
</script>

<tr>
  <th>ওজন</th>
  <td><div class="input-group"><span class="input-group-addon">কেজি</span><input required type="number" name="weight" id="weight" value="<?php print $weight; ?>" class="form-control input-sm" onkeyup="fn_per_kg_bag()" autocomplete="off"><span class="input-group-addon">.00</span></div></td>
  
<?php
	if(!empty($fetch_list['quantity'])){
		$quantity = addslashes($fetch_list['quantity']);
	}elseif(!empty($_POST['quantity'])){
		$quantity = addslashes($_POST['quantity']);
	}else{
		$quantity = '';
	}
?>

  <th>সংখ্যা</th>
  <td><div class="input-group"><span class="input-group-addon">বস্তা</span><input required type="number" name="quantity" id="quantity" value="<?php print $quantity; ?>" class="form-control input-sm" autocomplete="off"><span class="input-group-addon">.00</span></div></td>
</tr>

<?php
	if(!empty($fetch_list['date'])){
		$date = addslashes($fetch_list['date']);
	}elseif(!empty($_POST['date'])){
		$date = addslashes($_POST['date']);
	}else{
		$date = date("Y-m-d");
	}
?>

<tr>
  <th> তারিখ</th>
  <td colspan=3><input type="date" name="date" id="t_date" value="<?php print $date; ?>" class="form-control input-sm"></td>
</tr>

<tr>
	<td colspan="4"><input type="button" id="submit" onclick="transport_cart();" class="btn btn-primary" value="<?php if(!empty($_GET['id'])){ ?>Update Data<?php }else{ ?>Save Data<?php } ?>"></td>
</tr>	

</tbody>
</table>


<?php
if(!empty($_GET['previous_challan'])){
	$query = $conn->prepare("SELECT * FROM `transport_challan` WHERE `challan_no` = '".$_GET['previous_challan']."' "); 
	$query->execute();
	$fetch_list = $query->fetch(PDO::FETCH_ASSOC);
}
?>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tbody>

<?php
	if(!empty($fetch_list['challan_no'])){
		$challan_no = addslashes($fetch_list['challan_no']);
	}else if(!empty($_POST['challan_no'])){
		$challan_no = addslashes($_POST['challan_no']);
	}else{
		$challan_no = '';
	}
?>

<tr>
	<th> চালান নং </th>
	<td><input readonly type="text" class="form-control input-sm" placeholder="Click Here To Create Challan No" <?php if(empty($_GET['previous_challan'])){ ?> onfocus="fn_auto_inv()" <?php } ?> id="challan_no" value="<?php print $challan_no; ?>"/></td>

<?php
	if(!empty($fetch_list['truck_no'])){
		$truck_no = addslashes($fetch_list['truck_no']);
	}else if(!empty($_POST['truck_no'])){
		$truck_no = addslashes($_POST['truck_no']);
	}else{
		$truck_no = '';
	}
?>  

	<th>ট্রাক নং </th>
	<td id="own_transport_load"><input type="text" name="truck_no" id="truck_no" value="<?php print $truck_no; ?>" class="form-control input-sm"></td>
</tr>
 
<?php
	if(!empty($fetch_list['driver'])){
		$driver = addslashes($fetch_list['driver']);
	}else if(!empty($_POST['driver'])){
		$driver = addslashes($_POST['driver']);
	}else{
		$driver = 'Driver Name';
	}
?> 

<tr>
	<th>ড্রাইভারের নাম  </th>
	<td><input type="text" name="driver" id="driver" class="form-control input-sm" value="<?php print $driver; ?>" onfocus="this.select()" /></td>

<?php
	if(!empty($fetch_list['delivery'])){
		$delivery = addslashes($fetch_list['delivery']);
	}else if(!empty($_POST['delivery'])){
		$delivery = addslashes($_POST['delivery']);
	}else{
		$delivery = '0.00';
	}
?>  

	<th> ডেলিভারী  খরচ </th>
	<td><div class="input-group"> <span class="input-group-addon">TK</span><input type="number" name="delivery" id="delivery" class="form-control input-sm" value="<?php print $delivery; ?>" onfocus="this.select()" /><span class="input-group-addon">.00</span></div></td>
</tr> 

<?php
	if(!empty($fetch_list['scale'])){
		$scale = addslashes($fetch_list['scale']);
	}else if(!empty($_POST['scale'])){
		$scale = addslashes($_POST['scale']);
	}else{
		$scale = '';
	}
?>

<tr>
	<th>স্কেল ভাড়া</th>
	<td><div class="input-group"><span class="input-group-addon">TK</span><input type="number" name="scale" id="scale" class="form-control input-sm" value="<?php print $scale; ?>" onfocus="this.select()" /><span class="input-group-addon">.00</span></div></td>

<?php
	if(!empty($fetch_list['rent'])){
		$rent = addslashes($fetch_list['rent']);
	}else if(!empty($_POST['rent'])){
		$rent = addslashes($_POST['rent']);
	}else{
		$rent = '';
	}
?> 

	<th>ট্রাক ভাড়া </th>
	<td><div class="input-group"><span class="input-group-addon">TK</span><input type="number" name="rent" id="rent" class="form-control input-sm" value="<?php print $rent; ?>" onfocus="this.select()" /><span class="input-group-addon">.00</span></div></td>
</tr>

<?php
	if(!empty($fetch_list['scale_weight'])){
		$scale_weight = addslashes($fetch_list['scale_weight']);
	}else if(!empty($_POST['scale_weight'])){
		$scale_weight = addslashes($_POST['scale_weight']);
	}else{
		$scale_weight = '';
	}
?>

<tr>
	<th>স্কেল ওজন</th>
	<td><div class="input-group"><span class="input-group-addon">Kg</span><input type="number" name="scale_weight" id="scale_weight" class="form-control input-sm" value="<?php print $scale_weight; ?>" onfocus="this.select()" /><span class="input-group-addon">.00</span></div></td>

<?php
	if(!empty($fetch_list['godown'])){
		$godown = addslashes($fetch_list['godown']);
	}else if(!empty($_POST['godown'])){
		$godown = addslashes($_POST['godown']);
	}else{
		$godown = '';
	}
?>

  <th>গোডাউনে নাম</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="godown" name="godown">
			<option value=""> সিলেক্ট করুন </option>
	<?php
		$qry_g = $conn->prepare("SELECT `panel` FROM `admins` WHERE `panel` <> 'all' GROUP BY `panel` ORDER BY `panel` ASC");
		$qry_g->execute();
		$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
		foreach($fetch_g_list AS $result_g){  
		?>
			<option <?php if($godown==$result_g['panel']){ ?> selected <?php } ?> value="<?php print $result_g['panel']; ?>"> <?php print "$result_g[panel]"; ?> </option>
	<?php } ?>			
	</select></td>
</tr>

<tr>
	<th></th>
	<th style="text-align:right;" colspan="3"><input type="button" id="submit2" onclick="final_delivery_cart();" class="btn btn-success" value="Final Now"></th>
</tr>
</tbody>
</table>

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
