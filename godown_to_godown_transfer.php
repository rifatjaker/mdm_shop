<?php include ("auth.php") ?>
<!DOCTYPE html>
<html>
<?php include ("header.php") ?>
<?php include ("db.php") ?>

<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
<div class="wrapper">

<header class="main-header">
<?php  include("top_header.php") ?>
</header>

<aside class="main-sidebar">
<?php include("admin_nav.php") ?>
</aside>

<script>
function fn_g2gt_cart(){
	
	//get the VALUE
	var pre_id = $('#pre_id').val();
	var godown = $('#godown').val();
	var product_id = $('#product_id').val();
	var stock_quantity = $('#stock_quantity').val();
	var per_bag = $('#per_bag').val();
	var price_ratio = $('#price_ratio').val();
	var quantity = $('#quantity').val();
	var weight = $('#weight').val();
	var crashing_date = $('#datepicker').val();
	var godown2 = $('#godown2').val();

	// VALIDATION	
	if(godown==''){ alert("Please Select : গোডাউনে নাম (হইতে)"); $('#godown').focus(); return false; }
	if(product_id==''){ alert("Please Select : পণ্যের নাম"); $('#product_id').focus(); return false; }
	if(quantity==''){ alert("Please Enter : সংখ্যা"); $('#quantity').focus(); return false; }
	if(weight==''){ alert("Please Enter : ওজন"); $('#weight').focus(); return false; }
	if(crashing_date==''){ alert("Please Enter : তারিখ"); $('#crashing_date').focus(); return false; }
	if(parseFloat(stock_quantity) < parseFloat(weight)){ 
		alert("Sorry! stock is not available"); $('#weight').val(''); return false; 
	}
	if(godown2==''){ alert("Please Select : গোডাউনে নাম (পর্যন্ত)"); $('#godown2').focus(); return false; }
	if(godown==godown2){ alert("Sorry! একই গোডাউনে পণ্য ট্রান্সফার করা যাবে না"); $('#godown2').focus(); return false; }

	// BEFORE RESPONSE
	$('#submit').val('Please Wait...');
	document.getElementById('submit').disabled=true;
	document.getElementById('load_cart_list').innerHTML = 'Loading.....';

	//use ajax to run the check
	$.post("action_g2gt.php", {add_to_cart: 'yes', pre_id: pre_id, godown: godown, product_id: product_id, stock_quantity: stock_quantity, per_bag: per_bag, price_ratio: price_ratio, quantity: quantity, weight: weight, crashing_date: crashing_date, godown2: godown2}, function(result){
		
		if(result == 1){
			
			alert("Successfully inserted !!");
			$('#product_id').val('').select2();
			$('#quantity').val('');
			$('#weight').val('');
			$('#submit').val('Save Data');
			document.getElementById('submit').disabled=false;
			$("#load_cart_list").load("list_gtg_in.php?profile_id="+pre_id);
			
		}else if(result == 2){
			
			alert("Successfully updated !!");
			$('#submit').val('Update Data');
			document.getElementById('submit').disabled=false;
			$("#load_cart_list").load("list_gtg_in.php?profile_id="+pre_id);
			
		}else{
			
			alert(result);
			$('#submit').val('Save Data');
			document.getElementById('submit').disabled=false;
			$("#load_cart_list").load("list_gtg_in.php?profile_id="+pre_id);
		}
	
	});
}

// DELETE CART
function delete_g2gt_cart(delete_id,crashing_info,quantity){
	
	// confirm to delete
	var x = window.confirm("Are you sure to delete " + crashing_info + " and Qty: " + quantity + " ?");
	if(x){
		
		// before response
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		
		// use ajax to run the check
		$.post("action_g2gt.php", {delete_id: delete_id}, function(result){
			
			if(result == 5){
				
				alert("Successfully Deleted !!");
				$("#load_cart_list").load("list_gtg_in.php");
				
			}else{
				
				alert(result);
				$("#load_cart_list").load("list_gtg_in.php");
			}
		});
		
	}else{
		// do nothing
	}
}

// product name load
function fn_product_name_load(){
	
	// html data
	var godown = $('#godown').val();
	
	// before response
	document.getElementById('product_name_load').innerHTML = 'loading...';
	
	//use ajax to run the check
	$.post("page_nav.php", {getting_cinp: 'yes', godown: godown}, function(result){
		document.getElementById('product_name_load').innerHTML = result['pn_list'];
		$("#product_id").select2();
	});
}

// STOCK LOAD
function fn_stock_load(){
	
	// html data
	var godown = $('#godown').val();
	var product_id = $('#product_id').val();
	
	//use ajax to run the check
	$.post("page_nav.php", {getting_stock: 'raw_stock', godown: godown, product_id: product_id}, function(result){ 
		document.getElementById('stock_quantity').value = result['balance'];
		document.getElementById('price_ratio').value = result['price_ratio'];
		document.getElementById('per_bag').value = result['per_bag'];
	});
}
</script>			

<div class="content-wrapper">
<!-- Content Header (Page header) -->

<section class="content-header">
	<h1>
		<a href="godown_to_godown_transfer.php"><font color="green"><b> গোডাউন টু গোডাউন ট্রান্সফার </b></font></a>
	</h1>
	<ol class="breadcrumb">
		<li><a href="admin.php"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
		<li><a href="godown_to_godown_transfer.php">  গোডাউন টু গোডাউন ট্রান্সফার</a></li>
	</ol>
</section>

<!-- Main content -->
<section class="content">

<?php 
if(!empty($_GET['id'])){

	$query = $conn->prepare("SELECT * FROM `godown_to_godown_transfer` WHERE id='".$_GET['id']."' "); 
	$query->execute();
	$result_crashing_in = $query->fetch(PDO::FETCH_ASSOC);
}
?>						

<!-- Default box -->
<div class="box">
<div class="box-header with-border">
	<div class="box-tools pull-right">
	<button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
	  <i class="fa fa-minus"></i></button>
  </div>
</div>

<style>
.table tr th{ font-size:12px; font-family:verdana; font-weight:bold; }
.table tr td{ font-size:12px; font-family:verdana; font-weight:normal; }
</style>
	
<!-- /.box-body -->
<div class="box-footer">
<form action="godown_to_godown_transfer.php" method="post">

<input type="hidden" id="pre_id" value="<?php if(!empty($_GET['id'])){ print $_GET['id']; } ?>">

<table id="example1" class="table table-bordered table-striped">
<tbody>

<?php
if(!empty($result_crashing_in['godown'])){
	$godown = addslashes($result_crashing_in['godown']);
}else{
	$godown = '';
}
?>

<tr>
  <th>গোডাউনে নাম (হইতে)</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="godown" name="godown" onchange="fn_product_name_load();">
		<option value=""> সিলেক্ট করুন </option>
<?php
$qry_g = $conn->prepare("SELECT `panel` FROM `admins` WHERE `panel` <> 'all' GROUP BY `panel` ORDER BY `panel` ASC");
$qry_g->execute();
$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_g_list AS $result_g){  
?>
		<option <?php if($godown==$result_g['panel']){ ?> selected <?php } ?> value="<?php print $result_g['panel']; ?>"><?php print $result_g['panel']; ?></option>
<?php } // foreach ?>		
	</select></td>
</tr>

<?php
if(!empty($result_crashing_in['product_id'])){
	$product_id = addslashes($result_crashing_in['product_id']);
}else{
	$product_id = '';
}
?>

<tr>
	<th>পণ্যের নাম</th>
	<td id="product_name_load"><select class="form-control select2" style="width:100%" id="product_id" name="product_id" onchange="fn_stock_load();">
		<option value="">সিলেক্ট করুন</option>
<?php 
$name = $conn->prepare("SELECT * FROM `product_setup` WHERE `product_type`='কাঁচামাল পণ্য' ORDER BY `product_name` ASC");
$name->execute();
$fach_crashing_in = $name->fetchAll(PDO::FETCH_ASSOC);
foreach($fach_crashing_in AS $result_name){  
?>
		<option <?php if($product_id==$result_name['id']){ ?> selected <?php } ?> value="<?php print $result_name['id']; ?>"><?php print "$result_name[product_name]"; ?></option>
<?php } // foreach ?>
	   </select></td>
</tr>

<?php
if(!empty($result_crashing_in['stock_quantity'])){
	$stock_quantity = addslashes($result_crashing_in['stock_quantity']);
}else{
	$stock_quantity = '';
}
?>

<tr>
	<th>স্টক ওজন</th>
	<td>
		<div class="input-group">
			<span class="input-group-addon">কেজি</span>
			<input readonly class="form-control input-sm" type="number" name="stock_quantity" id="stock_quantity" value="<?php print $stock_quantity; ?>" />
			<span class="input-group-addon">.00</span>
		</div>
	</td>
</tr>

<?php
if(!empty($result_crashing_in['per_bag'])){
	$per_bag = addslashes($result_crashing_in['per_bag']);
}else{
	$per_bag = '';
}
?>

<tr>
	<th>প্রতি ব্যাগ</th>
	<td>
		<div class="input-group">
			<span class="input-group-addon">কেজি</span>
			<input readonly class="form-control input-sm" type="number" name="per_bag" id="per_bag" value="<?php print $per_bag; ?>" />
			<span class="input-group-addon">.00</span>
		</div>
	</td>
</tr>

<?php
if(!empty($result_crashing_in['price_ratio'])){
	$price_ratio = addslashes($result_crashing_in['price_ratio']);
}else{
	$price_ratio = '';
}
?>

<tr>
	<th>গড় মূল্য</th>
	<td>
		<div class="input-group">
			<span class="input-group-addon">প্রতি কেজি</span>
			<input readonly class="form-control input-sm" type="number" name="price_ratio" id="price_ratio" value="<?php print $price_ratio; ?>" />
			<span class="input-group-addon">.00</span>
		</div>
	</td>
</tr>

<?php
if(!empty($result_crashing_in['quantity'])){
	$quantity = addslashes($result_crashing_in['quantity']);
}else{
	$quantity = '';
}
?>

<tr>
	<th>সংখ্যা</th>
	<td>
		<div class="input-group">
			<span class="input-group-addon">বস্তা</span>
			<input class="form-control input-sm" type="number" name="quantity" id="quantity" value="<?php print $quantity; ?>" onkeyup="bag_calculate()" />
			<span class="input-group-addon">.00</span>
		 </div>
	</td>
</tr>

<script>
function bag_calculate(){
	var per_bag = parseFloat(document.getElementById("per_bag").value);
	var quantity = parseFloat(document.getElementById("quantity").value);
	document.getElementById("weight").value = per_bag * quantity;
}
</script>

<?php
	if(!empty($result_crashing_in['weight'])){
		$weight = addslashes($result_crashing_in['weight']);
	}elseif(!empty($_POST['weight'])){
		$weight = addslashes($_POST['weight']);
	}else{
		$weight = '';
	}
?>

<tr>
	<th>ওজন</th>
	<td>
		<div class="input-group">
			<span class="input-group-addon">কেজি</span>
			<input type="number" name="weight" id="weight" value="<?php print $weight; ?>" class="form-control input-sm" />
			<span class="input-group-addon">.00</span>
		</div>
	</td>
</tr>

<tr>
  <th>গোডাউনে নাম (পর্যন্ত)</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="godown2" name="godown2">
		<option value=""> সিলেক্ট করুন </option>
<?php
$qry_g = $conn->prepare("SELECT `panel` FROM `admins` WHERE `panel` <> 'all' GROUP BY `panel` ORDER BY `panel` ASC");
$qry_g->execute();
$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_g_list AS $result_g){  
?>
		<option <?php if($godown==$result_g['panel']){ ?> selected <?php } ?> value="<?php print $result_g['panel']; ?>"> <?php print "$result_g[panel]"; ?> </option>
<?php } // foreach ?>		
	</select></td>
</tr>

<?php
if(!empty($result_crashing_in['date'])){
	$date = date_create($result_crashing_in['date']);
}elseif(!empty($_POST['date'])){
	$date = date_create($_POST['date']);
}else{
	$date = date_create(date("Y-m-d"));
}
?>

<tr>
	<th><b>তারিখ</b></th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print date_format($date,"m/d/Y"); ?>" name="date" id="datepicker" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-end-date="0d"></td>
</tr>

<tr>
	<td colspan="4" style="text-align:right;"><input type="button" id="submit" onclick="fn_g2gt_cart();" class="btn btn-primary" value="<?php if(!empty($_GET['id'])){ ?>Update Data<?php }else{ ?>Save Data<?php } ?>"></td>
</tr>
</tbody>
</table>
</form>

</div>
<!-- /.box-footer-->
</div>
<!-- /.box -->
  

<div class="row">
<div class="col-xs-12"><div class="box  box-solid">
<div class="box-header with-border">
	<h3 class="box-title"><font color="green"><b> গোডাউন ট্রান্সফার তালিকা - <?php print date("d-M-Y"); ?> </b></font></h3>
	<div class="box-tools pull-right">
		<button type="button" class="btn btn-default btn-sm" data-widget="collapse"><i class="fa fa-minus"></i></button>
	</div>
</div>
<!-- /.box-header -->

<div class="box-body" id="load_cart_list">
	<div class="table-responsive">
		<?php include('list_gtg_in.php'); ?>
	</div>
</div>
<!-- /.box-body -->
</div>
<!-- /.box -->
</div>
</div>
<!-- /.row -->
 
</div>

</section>
<!-- /.content-wrapper -->
<?php include ("footer.php") ?>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
<!-- Create the tabs -->
<?php //include("change.php")?>
</aside>
<!-- /.control-sidebar -->

<div class="control-sidebar-bg"></div>
</div>

<!-- ./wrapper -->
<?php include("aljs.php") ?>
<!-- Page script -->

</body>
</html>