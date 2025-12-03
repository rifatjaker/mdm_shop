<?php include("auth.php"); ?>
<!DOCTYPE html>
<html>
<?php include("db.php"); ?>
<?php include ("header.php"); ?>
<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
<div class="wrapper">

  <header class="main-header">
<?php  include("top_header.php"); ?>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <?php  include("admin_nav.php"); ?>
    <!-- /.sidebar -->
  </aside>
  
<script language="javascript">
function info_primery_order(arg,arg2,arg3,arg4,arg5){ // Product id, delivery qty, present stock, price, weight

	// get html value
	var godown = $("#godown").val();
	var qty = $("#"+arg2).val();
	var present_stock = $("#"+arg3).val();
	var price = $("#"+arg4).val();
	var weight = $("#"+arg5).val();

	// STOCK Validation
	if(godown==''){ alert("Please Enter : গোডাউন"); $('#godown').focus(); return false; }
	if(weight==''){ alert("Please Enter : বিক্রয় কেজি"); $("#"+arg5).val().focus(); return false; }
	if(qty==''){ alert("Please Enter : সংখ্যা"); $("#"+arg2).val().focus(); return false; }
	if(price==''){ alert("Please Enter : প্রতি কেজি"); $("#"+arg4).val().focus(); return false; }
	
	/*
	if(parseFloat(weight) > parseFloat(present_stock)){ 
		alert("আপনার পণ্যটি স্টক এর পণ্য থেকে বেশি হয়েছে, অনুগ্রহ করে স্টক পণ্য থেকে কম পণ্য দিন."); 
		$("#"+arg5).focus(); return false; 
	}
	*/

	//use ajax to run the check
	document.getElementById('load_cart_list').innerHTML = 'Loading.....';
	$.post("action_customer_order.php",{ godown: godown, product_id: arg, qty: qty, present_stock: present_stock, price: price, weight: weight },
	function(result){
		if(result == 1){
			alert("আপনার অ্যাড কার্ডটি সুম্পূর্ণ হয়েছে");
			$("#"+arg5).val('');
			$("#"+arg5).focus();
			$("#load_cart_list").load("list_customer_order.php");
			// outer function
			get_present_stock(arg,arg3,godown);
			fn_auto_inv();
		}else{
			alert(result);
		}
	});
}
// end

// DELETE CART
function delete_pe_cart(delete_id,product_name,qty,product_id,ps_stock_id,godown){
var x = window.confirm("Are you sure to delete " + product_name + " and Qty: " + qty + " ?");
if(x){
//use ajax to run the check
$.post("action_customer_order.php", { delete_id: delete_id },
function(result){
	if(result == 5){ //alert(result);
		alert("Delete is :: Success !!");
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_customer_order.php");
		// outer function
		get_present_stock(product_id,ps_stock_id,godown);
		fn_auto_inv();
	}else{
		alert(result);
	}
});
}else{}
}

// GET PRESENT STOCK
function get_present_stock(arg,arg2,godown){
	$.post("json_value.php", { product_id: arg,godown: godown },
	function(result){
		document.getElementById(arg2).value = result['ps_stock'];
	});
}

// LOAD AUTO INV
function fn_auto_inv(){
document.getElementById('challan_no').value = 'Loading...';
//use ajax to run the check
$.post("json_value.php", { inv_for: 'primary_order_form' },
function(result){
	document.getElementById('challan_no').value = result['inv'];
	
	// invoice amount
	var cart_total = parseFloat(document.getElementById('cart_total').value);
	document.getElementById('invoice_amount').value = cart_total;
});
}

// FINAL primary DELIVERY
function final_order_cart(){
	
	//get the VALUE
	var challan_no = $('#challan_no').val();
	var buyer_type = $("#buyer_type").val();
	var customer_id = $('#customer_id').val();
	var previous_balance = $('#previous_balance').val();
	var invoice_amount = $('#invoice_amount').val();
	var sub_total = $('#sub_total').val();
	var labour = '0';
	var fare = '0';
	var net_total = '0';
	var receive = '0';
	var due = '0';
	var driver_name = '0';
	var truck_no = '0';
	var order_date = $('#datepicker').val();
	var delivery_date = $('#datepicker1').val();
	var particular2 = $('#particular2').val();
	var delivery_man = '0';

	// VALIDATION	
	if(challan_no==''){ alert("Please Enter : চালান নং"); $('#challan_no').focus(); return false; }
	if(buyer_type==''){ alert("Please Enter : ক্রেতার ধরন"); $('#buyer_type').focus(); return false; }
	if(customer_id==''){ alert("Please Enter : কাস্টমারের নাম"); $('#customer_id').focus(); return false; }
	if(labour==''){ alert("Please Enter : লেবার খরচ"); $('#labour').focus(); return false; }
	if(fare==''){ alert("Please Enter : ভাড়া"); $('#fare').focus(); return false; }
	if(receive==''){ alert("Please Enter : জমা"); $('#receive').focus(); return false; }
	if(driver_name==''){ alert("Please Enter : ড্রাইভারের নাম"); $('#driver_name').focus(); return false; }
	if(truck_no==''){ alert("Please Enter : ট্রাক নং"); $('#truck_no').focus(); return false; }
	if(order_date==''){ alert("Please Enter : অর্ডার তারিখ"); $('#datepicker').focus(); return false; }
	if(delivery_date==''){ alert("Please Enter : ডেলিভারি তারিখ"); $('#datepicker1').focus(); return false; }
	if(delivery_man==''){ alert("Please Enter : ডেলিভারি ম্যান"); $('#delivery_man').val().focus(); return false; }

	// BEFORE RESPONSE
	$('#submit').val('Please Wait...');
	document.getElementById('submit').disabled=true;

	//use ajax to run the check
	$.post("action_customer_order.php", { 
									challan_no: challan_no,
									buyer_type: buyer_type,
									customer_id: customer_id,
									previous_balance: previous_balance,
									invoice_amount: invoice_amount,
									sub_total: sub_total,
									labour: labour,
									fare: fare,
									net_total: net_total,
									receive: receive,
									due: due,
									driver_name: driver_name,
									truck_no: truck_no,
									order_date: order_date,
									delivery_date: delivery_date,
									particular2: particular2 ,
									delivery_man: delivery_man 
								},
	function(result){
		if(result == 4){ 
			//alert(result);
			alert("কাস্টমার অর্ডার সফলভাবে নেওয়া হয়েছে !! এখন সেলস মেমো প্রিন্ট করুন");
			//Form Value Clear
			$("#buyer_type").val('').select2();
			$("#customer_id").val('').select2();
			$("#previous_balance").val('');
			$("#invoice_amount").val('');
			//$("#labour").val('');
			//$("#fare").val('');
			//$("#net_total").val('');
			//$("#receive").val('');
			//$("#due").val('');
			//$("#driver_name").val('');
			//$("#truck_no").val('');
			$("#particular2").val('');
			$('#submit').val('Final Order');
			document.getElementById('submit').disabled=false;
			document.getElementById('load_cart_list').innerHTML = 'Loading.....';
			$("#load_cart_list").load("list_customer_order.php");
			fn_auto_inv();
			// Order challan
			window.open('primary_order_challan.php?inv='+challan_no,'Order Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
		}else if(result == 6){ 
			//alert(result);
			alert("Sorry !! Cart Is Empty.");
			$('#submit').val('Final Order');
			document.getElementById('submit').disabled=false;
		}else{
			alert(result);
		}
	});
}
// end

// count total qty
function fn_total_qty(arg1,arg2,arg3){
	var per_bag = parseFloat(document.getElementById(arg1).value);
	var weight = parseFloat(document.getElementById(arg2).value);
	document.getElementById(arg3).value = weight / per_bag;
}

// count total weight
function fn_total_weight(arg1,arg2,arg3){
	var per_bag = parseFloat(document.getElementById(arg1).value);
	var qty = parseFloat(document.getElementById(arg3).value);
	document.getElementById(arg2).value = qty * per_bag;
}
</script>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
	   <a href="customer_order.php"><font color="green"><b> কাস্টমার অর্ডার</b></font></a>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
	<li class="active">কাস্টমার অর্ডার</li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
	
<div class="box">
<div class="box-header">
  <h3 class="box-title"><font color="green"><b> আজকের কাস্টমার অর্ডার কার্ট </b></font></h3>
</div>
<!-- /.box-header -->
<div class="box-body" id="load_cart_list">
<div class="table-responsive">
  <?php include("list_customer_order.php"); ?>
  </div>
</div>
</div>	
	
	
<div class="box">
<!-- /.box-header -->
<div class="box-body">
<div class="table-responsive">

<script language="javascript">
function godown_search(data,data1){
	window.location = "customer_order.php?godown="+data+"&product_type="+data1;	
}	
</script>

<?php
if(!empty($_GET['godown'])){
	$godown = addslashes($_GET['godown']);
}else{
	$godown = '';
}
?>

<style>
#godown_info tr td { font-size:12px; font-family:verdana; border:1px solid #CCCCCC; !important; }
#godown_info tr th { font-size:12px; font-family:verdana; border:1px solid #CCCCCC; !important; }
</style>

<table id="godown_info" class="table table-bordered table-striped">	
<tr>
	<th style="font-size:14px;" colspan=4><font color="red"><b> আপনার পণ্য তালিকা অনুসন্ধান করুন </b></font></th>
</tr>

<tr>
  <th>গোডাউনের নাম</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="godown" name="godown" onchange="godown_search(godown.value,product_type.value);">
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

<?php
if(!empty($_GET['product_type'])){
	$product_type = addslashes($_GET['product_type']);
}else{
	$product_type = '';
}
?>
	
	<th><b>পণ্যের ধরন </b></th>
	<td><select class="form-control select2" name="product_type" id="product_type" onchange="godown_search(godown.value,product_type.value);">
			<option <?php if($product_type=='কাঁচামাল পণ্য'){ ?> selected <?php }?> value="কাঁচামাল পণ্য">কাঁচামাল  পণ্য</option>
			<option <?php if($product_type=='তৈরিকৃত পণ্য'){ ?> selected <?php }?> value="তৈরিকৃত পণ্য">তৈরিকৃত পণ্য</option>
	</select>
</tr>
</table>

<style>
#example1 tr td { font-size:12px; font-family:verdana; border:1px solid #CCCCCC; !important; }
#example1 tr th { font-size:12px; font-family:verdana; border:1px solid #CCCCCC; !important; }
</style>

<?php
if(!empty($_GET['godown'])){
?>
	
<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
	<th> পণ্যের নাম </th>
	<th> প্রতি ব্যাগ কেজি </th>
	<th> বিক্রয় কেজি </th>
	<th> বিক্রয় সংখ্যা </th>
	<th> প্রতি কেজি </th>
	<th> ব্যালান্স কেজি </th>
</tr>
</thead>

<tbody>

<?php 
$qry = $conn->prepare("SELECT A.*, B.`prodcuction_qty`, C.`primary_delivery`, D.`price`, E.`transport_qty`, F.`crashing_qty`  

FROM `product_setup` A 

/* READY PRODUCT STOCK */
	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `prodcuction_qty` FROM `crashing_out` WHERE `godown` = '".$_GET['godown']."' GROUP BY `product_id`) B ON (A.`id` = B.`product_id`)

	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `primary_delivery` FROM `info_primery_delivery` WHERE `godown` = '".$_GET['godown']."' GROUP BY `product_id`) C ON (A.`id` = C.`product_id`) 
/* END */

/* RAW GOODS STOCK */
	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `transport_qty` FROM `transport_challan` WHERE `godown` = '".$_GET['godown']."' GROUP BY `product_id`) E ON (A.`id` = E.`product_id`)

	LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `crashing_qty` FROM `crashing_in` WHERE `godown` = '".$_GET['godown']."' GROUP BY `product_id`) F ON (A.`id` = F.`product_id`) 
/* END */

LEFT JOIN `sales_price_setup` D ON (A.`id` = D.`product_id`) 

WHERE A.`product_type` = '".$_GET['product_type']."' GROUP BY A.`id` ORDER BY A.`product_name` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 
?>

<tr id="tr<?php print $result_product['id']; ?>">

	<td title="<?php print $result_product['id']; ?>"><b><?php print $result_product['product_name']; ?></b></td>
	
	<td class="center"><input readonly type="number" class="form-control input-sm" style="width: 100%;" id="per_bag<?php print $result_product['id']; ?>" step="0.001" value="<?php print number_format($result_product['per_bag'],2,'.',''); ?>"></td>
	
	<td class="center"><input type="number" step="0.001" value="0.00" class="form-control input-sm" style="width: 100%;" id="weight<?php print $result_product['id']; ?>" onkeyup="fn_total_qty('per_bag<?php print $result_product['id']; ?>','weight<?php print $result_product['id']; ?>','p_qty<?php print $result_product['id']; ?>')" onfocus="this.select()"></td>
	
	<td class="center"><input type="number" step="0.001" class="form-control input-sm" style="width: 100%;" value="0.00" id="p_qty<?php print $result_product['id']; ?>" onkeyup="fn_total_weight('per_bag<?php print $result_product['id']; ?>','weight<?php print $result_product['id']; ?>','p_qty<?php print $result_product['id']; ?>')" onfocus="this.select()"></td>
	
	<td class="center"><input type="number" step="0.001" class="form-control input-sm" style="width: 100%;" id="rate<?php print $result_product['id']; ?>" value="<?php print number_format($result_product['price'],2,'.',''); ?>" onkeyup="javascript:if(event.keyCode==13){ info_primery_order('<?php print $result_product['id']; ?>','p_qty<?php print $result_product['id']; ?>','ps<?php print $result_product['id']; ?>','rate<?php print $result_product['id']; ?>','weight<?php print $result_product['id']; ?>'); }" onfocus="this.select()"></td>
	
	<td><input readonly type="number" step="0.001" class="form-control input-sm" style="width: 100%;" value="<?php print number_format(($result_product['prodcuction_qty'] + $result_product['transport_qty']) - ($result_product['primary_delivery'] + $result_product['crashing_qty']),2,'.',''); ?>" id="ps<?php print $result_product['id']; ?>"></td>
</tr>

<?php 
	} //WHILE 
?>

</tbody> 
</table>  

<?php
	}
?>

</div>
</div>
<!-- /.box-body -->
</div>
<!-- /.box -->


<div class="box">
<div class="box-header">
  <h3 class="box-title"><font color="green"><b>কাস্টমার এন্ড অর্ডার বিলিং</b></font></h3>
</div>
<!-- /.box-header -->
<div class="box-body">
<div class="table-responsive">

<style>
#billing tr td { font-size:12px; font-family:verdana; }
#billing tr th { font-size:12px; font-family:verdana; }
</style>

<table id="billing" class="table table-bordered table-striped">
<tbody> 
<tr>
	<th>চালান নং</th>
	<td><input readonly type="text" class="form-control input-sm" placeholder="Click Hare To Create Challan No" onfocus="fn_auto_inv()" id="challan_no" ></td>

<script>
// GET BUYER LIST
function get_buyer_list(){
	var buyer_type = $('#buyer_type').val();
	// get data
	document.getElementById('buyer_list_load').innerHTML = 'loading...';
	$.post("json_value.php", { buyer_type: buyer_type },
	function(result){
		if(buyer_type == 'Customer'){
			document.getElementById('buyer_level_load').innerHTML = 'ক্রেতার নাম';
		}else{
			document.getElementById('buyer_level_load').innerHTML = 'মহাজনের নাম';
		}	
		document.getElementById('buyer_list_load').innerHTML = result['buyer_list'];
		$("#customer_id").select2();
		fn_auto_inv();
		billing_cal();
	});
}
</script>
	
	<th>ক্রেতার ধরন</th>
	<td ><select required class="form-control select2" style="width: 100%;" id="buyer_type" name="buyer_type" onchange="get_buyer_list()">
				<option value="">সিলেক্ট করুন </option>
				<option value="Customer">ক্রেতা</option>
				<option value="Supplier">মহাজন</option>
	</select></td>
</tr>						

<script>
// GET PRESENT BALANCE
function get_customer_bl(){
	var buyer_type = $('#buyer_type').val();
	var customer_id = $('#customer_id').val();
	$.post("json_value.php", { pv_customer_id: customer_id,buyer_type: buyer_type },
	function(result){
		document.getElementById('previous_balance').value = result['previous_balance'];
		fn_auto_inv();
		billing_cal();
	});
}
</script>

<tr>
	<th id="buyer_level_load">কাস্টমারের নাম</th>
	<td id="buyer_list_load"><select required class="form-control select2" style="width: 100%;" id="customer_id" name="customer_id" onchange="get_customer_bl()">
			<option value="">সিলেক্ট করুন </option>
	</select></td>
	
	<th>পূর্বের বকেয়া</th>
	<td><input readonly type="number" class="form-control input-sm" name="previous_balance" id="previous_balance" ></td>
</tr>

<script>
function billing_cal(){
	var previous_balance = parseFloat(document.getElementById('previous_balance').value);
	var invoice_amount = parseFloat(document.getElementById('invoice_amount').value);
	document.getElementById('sub_total').value = previous_balance + invoice_amount;
	var sub_total = parseFloat(document.getElementById('sub_total').value);
	
	//var labour = parseFloat(document.getElementById('labour').value);
	//document.getElementById('net_total').value = sub_total + labour;
	//var net_total = parseFloat(document.getElementById('net_total').value);
	
	//var receive = parseFloat(document.getElementById('receive').value);
	//document.getElementById('due').value = net_total - receive;
}
</script>


<tr>
	<th>ইনভয়েস টাকা</th>
	<td><input type="number" readonly class="form-control input-sm" name="invoice_amount" id="invoice_amount" value="<?php print number_format($total_value,2,'.',''); ?>"></td>
	
	<th>মোট টাকা</th>
	<td><input readonly type="number" class="form-control input-sm" name="sub_total" id="sub_total"></td>
</tr>
	
<tr>
	<th>অর্ডার তারিখ</th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print date("m/d/Y"); ?>" name="date" id="datepicker" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-end-date="0d"></td>

	<th>ডেলিভারি তারিখ</th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print date("m/d/Y"); ?>" name="delivery_date" id="datepicker1" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-start-date="0d"></td>
</tr>

<tr>
	<th>বিবরণ</th>
	<td><textarea class="form-control input-sm" name="particular2" id="particular2"></textarea></td>
</tr>
<tr>
<td style="text-align:right;" colspan="4"><input type="button" id="submit" onclick="final_order_cart();" class="btn btn-success" value="Final Order"></td>
</tr>

</tbody>
</table>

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
<!-- Page script -->

</body>
</html>
