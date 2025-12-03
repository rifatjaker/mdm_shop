<?php 
include("auth.php"); 
include("clean.php"); 

// html data
$edit_invoice = (!empty($_GET['invoice'])) ? clean($_GET['invoice']) : '0';
?>
<!DOCTYPE html>
<html>
<?php include("db.php"); ?>
<?php include ("header.php"); ?>
<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
<div class="wrapper">

<header class="main-header">
	<?php  include("top_header.php"); ?>
</header>

<aside class="main-sidebar">
  <?php  include("admin_nav.php"); ?>
</aside>

<?php
// INVOICE DATA
$sql = $conn->prepare("SELECT * FROM `info_primery_delivery` WHERE challan_no='".$edit_invoice."' AND NOT challan_no='0' ");
$sql->execute();
$fetch_inv = $sql->fetch(PDO::FETCH_ASSOC);
// Ensure $fetch_inv is always an array to prevent "array offset on value of type bool" errors
if ($fetch_inv === false) {
    $fetch_inv = array();
}
?>
  
<script>
// Product id, delivery qty, present stock, price, weight
function info_primery_delivery(arg,arg2,arg3,arg4,arg5){

	// get html value
	var edit_challan_no = $('#edit_challan_no').val();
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

	// use ajax to run the check
	document.getElementById('load_cart_list').innerHTML = 'Loading.....';
	
	// send to server
	$.post("action_delivery.php",{godown: godown, product_id: arg, qty: qty, present_stock: present_stock, price: price, weight: weight, edit_challan_no: edit_challan_no}, function(result){
		
		if(result == 1){
			
			alert("আপনার অ্যাড কার্ডটি সুম্পূর্ণ হয়েছে");
			$("#"+arg5).val('');
			$("#"+arg5).focus();
			$("#load_cart_list").load("list_sales.php?invoice="+edit_challan_no);
			get_present_stock(arg,arg3,godown);
			fn_auto_inv();
			
		}else{
			
			alert(result);
		}
		
	});
}

// DELETE CART
function delete_pe_cart(delete_id,product_name,qty,product_id,ps_stock_id,godown){
	
	// confirm box
	var x = window.confirm("Are you sure to delete " + product_name + " and Qty: " + qty + " ?");
	if(x){
		
		// html data
		var edit_challan_no = $('#edit_challan_no').val();
		
		// before response
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		
		//use ajax to run the check
		$.post("action_delivery.php", { delete_id: delete_id },function(result){
			
			if(result == 5){
				
				alert("Delete is :: Success !!");
				$("#load_cart_list").load("list_sales.php?invoice="+edit_challan_no);
				get_present_stock(product_id,ps_stock_id,godown);
				fn_auto_inv();
				
			}else{
				
				alert(result);
				$("#load_cart_list").load("list_sales.php?invoice="+edit_challan_no);
				fn_auto_inv();
			}
		});
		
	}else{
		// do nothing
	}
}

// GET PRESENT STOCK
function get_present_stock(arg,arg2,godown){
	$.post("json_value.php", { product_id: arg,godown: godown },function(result){
		document.getElementById(arg2).value = result['ps_stock'];
	});
}

// LOAD AUTO INV
function fn_auto_inv(){
	
	// html data
	var edit_challan_no = $('#edit_challan_no').val();
	
	// before response
	document.getElementById('challan_no').value = 'Loading...';
	
	//use ajax to run the check
	$.post("json_value.php", {inv_for: 'primary_delivery_form', edit_challan_no: edit_challan_no},function(result){
		
		document.getElementById('challan_no').value = result['inv'];
		var cart_total = parseFloat(document.getElementById('cart_total').value);
		document.getElementById('invoice_amount').value = cart_total;
	});
}

// FINAL primary DELIVERY
function final_delivery_cart(){
	
	// get the VALUE
	var edit_challan_no = $('#edit_challan_no').val();
	var challan_no = $('#challan_no').val();
	var order_challan_no = $('#order_challan_no').val();
	var buyer_type = $("#buyer_type").val();
	var customer_id = $('#customer_id').val();
	var previous_balance = $('#previous_balance').val();
	var invoice_amount = $('#invoice_amount').val();
	var sub_total = $('#sub_total').val();
	var labour = $('#labour').val();
	var fare = $('#fare').val();
	var net_total = $('#net_total').val();
	var receive = $('#receive').val();
	var due = $('#due').val();
	var driver_name = $('#driver_name').val();
	var truck_no = $('#truck_no').val();
	var sales_date = $('#datepicker').val();
	var particular2 = $('#particular2').val();
	var delivery_man = $('#delivery_man').val();

	// VALIDATION	
	if(challan_no==''){ alert("Please Enter : চালান নং"); $('#challan_no').focus(); return false; }
	if(buyer_type==''){ alert("Please Enter : ক্রেতার ধরন"); $('#buyer_type').focus(); return false; }
	if(customer_id==''){ alert("Please Enter : কাস্টমারের নাম"); $('#customer_id').focus(); return false; }
	if(labour==''){ alert("Please Enter : লেবার খরচ"); $('#labour').focus(); return false; }
	if(fare==''){ alert("Please Enter : ভাড়া"); $('#fare').focus(); return false; }
	if(receive==''){ alert("Please Enter : জমা"); $('#receive').focus(); return false; }
	if(driver_name==''){ alert("Please Enter : ড্রাইভারের নাম"); $('#driver_name').focus(); return false; }
	if(truck_no==''){ alert("Please Enter : ট্রাক নং"); $('#truck_no').focus(); return false; }
	if(sales_date==''){ alert("Please Enter : বিক্রয় তারিখ"); $('#datepicker').focus(); return false; }
	if(delivery_man==''){ alert("Please Enter : ডেলিভারি ম্যান"); $('#delivery_man').val().focus(); return false; }

	// BEFORE RESPONSE
	$('#submit').val('Please Wait...');
	document.getElementById('submit').disabled=true;
	document.getElementById('load_cart_list').innerHTML = 'Loading.....';

	//use ajax to run the check
	$.post("action_delivery.php", {challan_no: challan_no, order_challan_no: order_challan_no, buyer_type: buyer_type, customer_id: customer_id, previous_balance: previous_balance, invoice_amount: invoice_amount, sub_total: sub_total, labour: labour, fare: fare, net_total: net_total, receive: receive, due: due, driver_name: driver_name, truck_no: truck_no, sales_date: sales_date, particular2: particular2, delivery_man: delivery_man, edit_challan_no: edit_challan_no}, function(result){
		
		if(result == 4){
		
			alert("পণ্য বিক্রয় সফলভাবে নেওয়া হয়েছে !! এখন সেলস মেমো প্রিন্ট করুন");

			// cash memo
			window.open('primary_delivery_challan.php?inv='+challan_no,'Cash memo','toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=1, resizable=yes, copyhistory=no, width=970, height=600');
			
			// delivery challan
			window.open('primary_delivery_challan2.php?inv='+challan_no,'Delivery Challan','toolbar=no, location=no, directories=no, status=no,menubar=no, scrollbars=1, resizable=yes, copyhistory=no, width=970, height=600');
			
			// truck challan
			window.open('primary_delivery_challan3.php?inv='+challan_no,'Truck Challan','toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=1, resizable=yes, copyhistory=no, width=970, height=600');
			
			// reload window
			window.location="sales.php";
			
		}else if(result == 6){
		
			alert("Sorry !! Cart data is empty.");
			$('#submit').val('Final Delivery');
			document.getElementById('submit').disabled=false;
			$("#load_cart_list").load("list_sales.php");
			fn_auto_inv();

		}else{
			
			alert(result);
			document.getElementById('submit').disabled=false;
			$("#load_cart_list").load("list_sales.php");
			fn_auto_inv();
		}
	});
}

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
	   <a href="sales.php"><font color="green"><b> পণ্য বিক্রয়</b></font></a>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
	<li class="active">পণ্য বিক্রয়</li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
	
<div class="box">
<div class="box-header">
  <h3 class="box-title"><font color="green"><b> আজকের বিক্রয় কার্ট </b></font></h3>
</div>
<!-- /.box-header -->
<div class="box-body" id="load_cart_list">Sales cart data is loading....</div>
</div>	
	
	
<div class="box">
<!-- /.box-header -->
<div class="box-body">
<div class="table-responsive">

<script language="javascript">
function godown_search(data,data1,data2){
	window.location = "sales.php?godown="+data+"&product_type="+data1+"&invoice="+data2;	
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
  <td><select required class="form-control input-sm select2" style="width:100%" id="godown" name="godown" onchange="godown_search(godown.value,product_type.value,'<?php print $edit_invoice; ?>');">
		<option value=""> সিলেক্ট করুন </option>
<?php
$qry_g = $conn->prepare("SELECT `panel` FROM `admins` WHERE `panel` <> 'all' GROUP BY `panel` ORDER BY `panel` ASC");
$qry_g->execute();
$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_g_list AS $result_g){  
?>
		<option <?php if($godown==$result_g['panel']){ ?> selected <?php } ?> value="<?php print $result_g['panel']; ?>"> <?php print "$result_g[panel]"; ?> </option>
<?php } ?>			
	</select>
	</td>

<?php
if(!empty($_GET['product_type'])){
	$product_type = addslashes($_GET['product_type']);
}else{
	$product_type = 'তৈরিকৃত পণ্য';
}
?>
	
	<th><b>পণ্যের ধরন </b></th>
	<td><select class="form-control select2" name="product_type" id="product_type" onchange="godown_search(godown.value,product_type.value,'<?php print $edit_invoice; ?>');">
			<option <?php if($product_type=='কাঁচামাল পণ্য'){ ?> selected <?php } ?> value="কাঁচামাল পণ্য">কাঁচামাল  পণ্য</option>
			<option <?php if($product_type=='তৈরিকৃত পণ্য'){ ?> selected <?php } ?> value="তৈরিকৃত পণ্য">তৈরিকৃত পণ্য</option>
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
$qry = $conn->prepare("SELECT A.*, B.`prodcuction_qty`, C.`primary_delivery`, D.`price`, E.`transport_qty`, F.`crashing_qty`, gin.`gin_qty`, gout.`gout_qty`  

FROM `product_setup` A 

/* ++++ READY PRODUCT STOCK ++++ */
LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `prodcuction_qty` FROM `crashing_out` WHERE `godown` = '".$_GET['godown']."' GROUP BY `product_id`) B ON (A.`id` = B.`product_id`)

LEFT JOIN (SELECT `product_id`, sum(`weight`) AS `primary_delivery` FROM `info_primery_delivery` WHERE `godown` = '".$_GET['godown']."' GROUP BY `product_id`) C ON (A.`id` = C.`product_id`) 

/* ++++ RAW GOODS STOCK ++++ */
LEFT JOIN (SELECT product_id, sum(weight) AS transport_qty FROM `transport_challan` WHERE godown='".$_GET['godown']."' GROUP BY product_id) E ON (A.`id` = E.`product_id`)

LEFT JOIN (SELECT product_id, sum(weight) AS crashing_qty FROM `crashing_in` WHERE godown='".$_GET['godown']."' GROUP BY product_id) F ON (A.`id` = F.`product_id`) 

/* ++++ GODOWN IN ++++ */
LEFT JOIN (SELECT product_id, sum(weight) AS `gin_qty` FROM `godown_to_godown_transfer` WHERE godown2='".$_GET['godown']."' GROUP BY product_id) gin ON (A.id = gin.product_id) 

/* ++++ GODOWN OUT ++++ */
LEFT JOIN (SELECT `product_id`, sum(weight) AS `gout_qty` FROM `godown_to_godown_transfer` WHERE godown='".$_GET['godown']."' GROUP BY `product_id`) gout ON (A.`id` = gout.`product_id`)

LEFT JOIN `sales_price_setup` D ON (A.id = D.product_id) 

WHERE A.product_type='".$_GET['product_type']."' GROUP BY A.id ORDER BY A.product_name ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $result_product){ 

	$balance_qty = number_format(($result_product['prodcuction_qty'] + $result_product['transport_qty'] + $result_product['gin_qty']) - ($result_product['primary_delivery'] + $result_product['crashing_qty'] + $result_product['gout_qty']),2,'.','');
?>

<tr id="tr<?php print $result_product['id']; ?>">

	<td title="<?php print $result_product['id']; ?>"><b><?php print $result_product['product_name']; ?></b></td>
	
	<td class="center"><input readonly type="number" class="form-control input-sm" style="width: 100%;" id="per_bag<?php print $result_product['id']; ?>" step="0.001" value="<?php print number_format($result_product['per_bag'],2,'.',''); ?>"></td>
	
	<td class="center"><input type="number" step="0.001" value="0.00" class="form-control input-sm" style="width: 100%;" id="weight<?php print $result_product['id']; ?>" onkeyup="fn_total_qty('per_bag<?php print $result_product['id']; ?>','weight<?php print $result_product['id']; ?>','p_qty<?php print $result_product['id']; ?>')" onfocus="this.select()"></td>
	
	<td class="center"><input type="number" step="0.001" class="form-control input-sm" style="width: 100%;" value="0.00" id="p_qty<?php print $result_product['id']; ?>" onkeyup="fn_total_weight('per_bag<?php print $result_product['id']; ?>','weight<?php print $result_product['id']; ?>','p_qty<?php print $result_product['id']; ?>')" onfocus="this.select()"></td>
	
	<td class="center"><input type="number" step="0.001" class="form-control input-sm" style="width: 100%;" id="rate<?php print $result_product['id']; ?>" value="<?php print number_format($result_product['price'],2,'.',''); ?>" onkeyup="javascript:if(event.keyCode==13){ info_primery_delivery('<?php print $result_product['id']; ?>','p_qty<?php print $result_product['id']; ?>','ps<?php print $result_product['id']; ?>','rate<?php print $result_product['id']; ?>','weight<?php print $result_product['id']; ?>'); }" onfocus="this.select()"></td>
	
	<td><input readonly type="number" step="0.001" class="form-control input-sm" style="width: 100%;" value="<?php print $balance_qty; ?>" id="ps<?php print $result_product['id']; ?>"></td>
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
	<h3 class="box-title"><font color="green"><b>বিলিং</b></font></h3>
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
	<th style="vertical-align:middle;">চালান নং</th>
	<td>
		<input readonly type="text" class="form-control input-sm" placeholder="Click Hare To Create Challan No" onfocus="fn_auto_inv()" id="challan_no" value="<?php print $edit_invoice; ?>" />
		
		<input type="hidden" id="edit_challan_no" value="<?php print $edit_invoice; ?>" />
	</td>
</tr>

<tr>	
	<th style="vertical-align:middle;">অর্ডার চালান নং</th>
	<td>
		<input type="number" class="form-control input-sm" id="order_challan_no" style="width:200px; float:left;" value="<?php print (!empty($fetch_inv['order_challan_no']) ? $fetch_inv['order_challan_no'] : ''); ?>" /> &nbsp; 
		<input type="button" class="btn btn-sm btn-danger" id="order_challan_search" value="Search" onclick="fn_order_inv(order_challan_no.value);" />
	</td>
	
	<th style="vertical-align:middle;">ক্রেতার ধরন</th>
	<td ><select required class="form-control select2" style="width: 100%;" id="buyer_type" name="buyer_type" onchange="get_buyer_list()">
				<option value="">সিলেক্ট করুন </option>
				<option <?php if(!empty($fetch_inv['buyer_type']) && $fetch_inv['buyer_type']=='Customer'){ ?> selected <?php } ?> value="Customer">ক্রেতা</option>
				<option <?php if(!empty($fetch_inv['buyer_type']) && $fetch_inv['buyer_type']=='Supplier'){ ?> selected <?php } ?> value="Supplier">মহাজন</option>
		</select>
	</td>
</tr>

<tr>
	<th style="vertical-align:middle;" id="buyer_level_load">কাস্টমারের নাম</th>
	<td id="buyer_list_load">
		<select required class="form-control select2" style="width: 100%;" id="customer_id" name="customer_id" onchange="get_customer_bl()">
			<option value="">সিলেক্ট করুন </option>
		</select>
	</td>
	
	<th style="vertical-align:middle;">পূর্বের বকেয়া</th>
	<td><input readonly type="number" class="form-control input-sm" name="previous_balance" id="previous_balance" value="<?php print (!empty($fetch_inv['previous_balance']) ? $fetch_inv['previous_balance'] : ''); ?>" /></td>
</tr>

<tr>
	<th style="vertical-align:middle;">ইনভয়েস টাকা</th>
	<td><input type="number" readonly class="form-control input-sm" name="invoice_amount" id="invoice_amount" value="<?php print number_format((!empty($fetch_inv['invoice_amount']) ? $fetch_inv['invoice_amount'] : 0),2,'.',''); ?>"></td>
	
	<th style="vertical-align:middle;">মোট টাকা</th>
	<td><input readonly type="number" class="form-control input-sm" name="sub_total" id="sub_total"></td>
</tr>

<tr>
	<th style="vertical-align:middle;">লেবার খরচ</th>
	<td><input type="number" onkeyup="billing_cal();" class="form-control input-sm" name="labour" id="labour" value="<?php print (!empty($fetch_inv['labour']) ? $fetch_inv['labour'] : ''); ?>" autocomplete="off" /></td>

	<th style="vertical-align:middle;">সর্বমোট</th>
	<td><input readonly type="number" class="form-control input-sm" name="net_total" id="net_total"></td>
</tr>

<tr>	
	<th style="vertical-align:middle;">জমা</th>
	<td><input type="number" class="form-control input-sm" onkeyup="billing_cal();" name="receive" id="receive" value="<?php print (!empty($fetch_inv['receive']) ? $fetch_inv['receive'] : ''); ?>" autocomplete="off" /></td>

	<th style="vertical-align:middle;">বাকি</th>
	<td><input readonly type="number" class="form-control input-sm" name="due" id="due" value="<?php print (!empty($fetch_inv['due']) ? $fetch_inv['due'] : ''); ?>" /></td>
</tr>	
<?php 
	$str_explode = (!empty($fetch_inv['particular'])) ? explode("@", $fetch_inv['particular']) : array('', ''); 
?>	
<tr>	
	<th style="vertical-align:middle;">ড্রাইভারের নাম</th>
	<td><input type="text" class="form-control input-sm" name="driver_name" id="driver_name" value="<?php print (!empty($str_explode[0])) ? $str_explode[0] : ''; ?>" /></td>

	<th style="vertical-align:middle;">ট্রাক নং</th>
	<td><input type="text" class="form-control input-sm" name="truck_no" id="truck_no" value="<?php print (!empty($str_explode[1])) ? $str_explode[1] : ''; ?>" /></td>
<tr>

<tr>
	<th style="vertical-align:middle;">ভাড়া</th>
	<td><input type="number" class="form-control input-sm" name="fare" id="fare" value="<?php print (!empty($fetch_inv['fare']) ? $fetch_inv['fare'] : ''); ?>" /></td>
	
	<th style="vertical-align:middle;">বিক্রয় তারিখ</th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print (!empty($fetch_inv['date'])) ? date("m/d/Y",strtotime($fetch_inv['date'])) : date("m/d/Y"); ?>" name="date" id="datepicker" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-end-date="0d"></td>
</tr>

<tr>
	<th style="vertical-align:middle;">ডেলিভারি ম্যান</th>
	<td><input type="text" class="form-control input-sm" name="delivery_man" id="delivery_man" value="<?php print (!empty($fetch_inv['delivery_man']) ? $fetch_inv['delivery_man'] : ''); ?>" /></td>
	
   <th style="vertical-align:middle;">বিবরণ</th>
   <td><textarea class="form-control input-sm" name="particular2" id="particular2"><?php print (!empty($fetch_inv['particular2']) ? $fetch_inv['particular2'] : ''); ?></textarea></td>
</tr>

<tr>
<td style="text-align:right;" colspan="4"><input type="button" id="submit" onclick="final_delivery_cart();" class="btn btn-success" value="Final Delivery"></td>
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
	<?php include("change.php"); ?>
</aside>
<!-- /.control-sidebar -->
  
<div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<?php include("aljs.php"); ?>
<!-- Page script -->

<script>
$(function(){
	
	// html data
	var edit_challan_no = $("#edit_challan_no").val();
	
	// callback
	if(parseFloat(edit_challan_no) > 0){
		$.when( get_buyer_list() ).done(function() { 
			setTimeout(function() { $("#customer_id").val("<?php print (!empty($fetch_inv['customer_id']) ? $fetch_inv['customer_id'] : ''); ?>").select2() },1000); 
		});
	}
	
	// load cart data
	$("#load_cart_list").load("list_sales.php?invoice="+edit_challan_no);
});

// GET BUYER LIST
function get_buyer_list(){
	
	// html data
	var buyer_type = $('#buyer_type').val();
	
	// before response
	document.getElementById('buyer_list_load').innerHTML = 'loading...';
	
	// send to server
	$.post("json_value.php", { buyer_type: buyer_type },function(result){
		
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

// GET PRESENT BALANCE
function get_customer_bl(){
	
	// html data
	var buyer_type = $('#buyer_type').val();
	var customer_id = $('#customer_id').val();
	
	// send to server
	$.post("json_value.php", { pv_customer_id: customer_id,buyer_type: buyer_type },function(result){
		document.getElementById('previous_balance').value = result['previous_balance'];
		fn_auto_inv();
		billing_cal();
	});
}

// calculation billing part
function billing_cal(){
	var previous_balance = parseFloat(document.getElementById('previous_balance').value);
	var invoice_amount = parseFloat(document.getElementById('invoice_amount').value);
	document.getElementById('sub_total').value = previous_balance + invoice_amount;
	var sub_total = parseFloat(document.getElementById('sub_total').value);
	
	var labour = parseFloat(document.getElementById('labour').value);
	document.getElementById('net_total').value = sub_total + labour;
	var net_total = parseFloat(document.getElementById('net_total').value);
	
	var receive = parseFloat(document.getElementById('receive').value);
	document.getElementById('due').value = net_total - receive;
}

// print order invoice
function fn_order_inv(challan_no){
	window.open('primary_order_challan.php?inv='+challan_no,'Order Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
}
</script>

</body>
</html>