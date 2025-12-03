<?php include("auth.php"); ?>
<!DOCTYPE html>
<html>
<?php include("header.php"); ?>
<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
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
function calculate_total(){
	var x = parseFloat(document.getElementById("weight").value);
	var y = parseFloat(document.getElementById("price").value);
	document.getElementById("total_price").value = x * y;
	document.getElementById("bag").value = x / 50;
}	

// Add cart
function supplier_cart(){
//get the VALUE FOR EDIT
var pre_id = $('#pre_id').val(); // only for edit
var previous_challan = $('#previous_challan').val(); // only for edit
var supplier_id = $('#supplier_id').val();
var product_id = $('#product_id').val();
var brand = $('#brand').val();
var bag = $('#bag').val();
var weight = $('#weight').val();
var price = $('#price').val();
var total_price = $('#total_price').val();
var bag_amount = $('#bag_amount').val();
var labour = $('#labour').val();
var transport_id = $('#transport_id').val();
var challan_date = $('#date').val();
var particular = $('#datepicker2').val();

// VALIDATION	
if(supplier_id==''){ alert("Please Select : মহাজনের নাম	"); $('#supplier_id').focus(); return false; }
if(product_id==''){ alert("Please Select : পণ্যের নাম "); $('#product_id').focus(); return false; }
if(brand==''){ alert("Please Select : মার্কা "); $('#brand').focus(); return false; }
if(bag==''){ alert("Please Entry : সংখ্যা "); $('#bag').focus(); return false; }
if(weight==''){ alert("Please Entry : ওজন "); $('#weight').focus(); return false; }
if(price==''){ alert("Please Entry : মূল্য / ধর "); $('#price').focus(); return false; }
if(bag_amount==''){ alert("Please Entry : বস্তার টাকা"); $('#bag_amount').focus(); return false; }
if(labour==''){ alert("Please Entry : লেবার টাকা"); $('#labour').focus(); return false; }
if(transport_id==''){ alert("Please Select : ট্রান্সপোর্টের  নাম"); $('#transport_id').focus(); return false; }
if(challan_date==''){ alert("Please Entry : তারিখ "); $('#date').focus(); return false; }

// BEFORE RESPONSE
$('#submit').val('Please Wait...');
document.getElementById('submit').disabled=true;

//use ajax to run the check
$.post("action_supplier_challan.php", {pre_id: pre_id,supplier_id: supplier_id,product_id: product_id,brand: brand,bag: bag,weight: weight,price: price,total_price: total_price,labour: labour,challan_date: challan_date,transport_id: transport_id,particular: particular,bag_amount:bag_amount,duplicate_supplier: <?php if(!empty($_SESSION['supplier_id'])){ print $_SESSION['supplier_id']; }else{ print "0"; } ?>},
function(result){
	if(result == 1){ //alert(result);
		alert("add cart is :: Success !!");
		//Form Value Clear
		$('#bag').val('');
		$('#weight').val('');
		$('#price').val('');
		$('#particular').val('');
		$('#total_price').val('');
		$('#bag_amount').val('');
		$('#labour').val('');
		$('#submit').val('Save Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_supplier_setup.php?previous_challan="+previous_challan+"&id="+pre_id);
	}else if(result == 2){ //alert(result);
		alert("Cart update is :: Success !!");
		$('#submit').val('Update Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_supplier_setup.php?previous_challan="+previous_challan+"&id="+pre_id);
	}else if(result == 3){ //alert(result);
		alert("Sorry !! Form Save Failed for ambigious supplier.");
		window.location.reload();
	}else{
		alert(result);
	}
});
}


// DELETE CART
function delete_supplier_cart(delete_id,info,previous_challan){
var x = window.confirm("Are you sure to delete Supplier ( " + info + " ) ?");
if(x){
document.getElementById('load_cart_list').innerHTML = 'Loading.....';	
//use ajax to run the check
$.post("action_supplier_challan.php", { delete_id: delete_id },
function(result){
	if(result == 5){ //alert(result);
		alert("DELETE is :: Success !!");
		$("#load_cart_list").load("list_supplier_setup.php?previous_challan="+previous_challan);
	}else{
		alert(result);
	}
});
}else{}
}


// LOAD AUTO INV
function fn_auto_inv(){
	document.getElementById('challan_no').value = 'Loading...';
	//use ajax to run the check
	$.post("json_value.php", { inv_for: 'supplier_challan' },
	function(result){
		document.getElementById('challan_no').value = result['inv'];
	});
}

// FINAL primary DELIVERY
function final_delivery_cart(){
//get the VALUE
var challan_no = $('#challan_no').val();

// VALIDATION	
if(challan_no==''){ alert("Please Enter : Challan No"); $('#challan_no').focus(); return false; }

// BEFORE RESPONSE
$('#submit2').val('Please Wait...');
document.getElementById('submit2').disabled=true;

//use ajax to run the check
$.post("action_supplier_challan.php", { Final: 'yes',challan_no: challan_no },
function(result){
if(result == 4){ //alert(result);
	alert("ADD card FINAL is :: Success !!");
	//Form Value Clear
	$('#submit2').val('Final Now');
	document.getElementById('submit2').disabled=false;
	document.getElementById('load_cart_list').innerHTML = 'Loading.....';
	$("#load_cart_list").load("list_supplier_setup.php");
	fn_auto_inv();
	window.open('challan_sales.php?inv='+challan_no,'Purchase Challan','toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=1,resizable=yes,copyhistory=no,width=970,height=600');
	window.location="supplier_challan.php";
}else if(result == 6){ //alert(result);
	alert("Sorry !!  Cart Is Empty.");
	$('#submit2').val('Final Now');
	document.getElementById('submit2').disabled=false;
}else{
	alert(result);
}
});
}
</script>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
           <a href="supplier_challan.php"> মহাজন চালান </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> মহাজন চালান</li>
      </ol>
    </section>

<style>
#table tr td { border:1px solid #CCCCCC; !important; }
#table tr th { border:1px solid #CCCCCC; !important; }
.table tr th{ font-size:11px; font-family:verdana; font-weight:bold; }
.table tr td{ font-size:12px; font-family:verdana; font-weight:normal; }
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
             <?php include("list_supplier_setup.php");?>
           </div>
            </div>
            <!-- /.box-body -->
          </div>
	
	
      <!-- SELECT2 EXAMPLE -->
      <div class="box box-default">

<?php 
if(!empty($_GET['id'])){
	$query = $conn->prepare("SELECT * FROM `supplier_challan` WHERE `id` = '".$_GET['id']."' "); 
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
	if(!empty($fetch_list['supplier_id'])){
		$supplier_id = addslashes($fetch_list['supplier_id']);
	}elseif(!empty($_POST['supplier_id'])){
		$supplier_id = addslashes($_POST['supplier_id']);
	}else{
		if(!empty($_SESSION['supplier_id'])){
			$supplier_id = $_SESSION['supplier_id'];
		}else{
			$supplier_id = '';
		}		
	}
?>
	
<tr>
  <th>মহাজনের নাম</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="supplier_id" name="supplier_id">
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
  <td><select required class="form-control input-sm select2" style="width:100%" id="product_id" name="product_id">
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

<?php
	if(!empty($fetch_list['brand'])){
		$brand = addslashes($fetch_list['brand']);
	}elseif(!empty($_POST['brand'])){
		$brand = addslashes($_POST['brand']);
	}else{
		$brand = '';
	}
?>

<tr>
	<th>মার্কা</th>
	<td><input type="text" name="brand" id="brand" value="<?php print $brand; ?>" class="form-control input-sm"></td>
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

<tr>
  <th>ওজন</th>
  <td><div class="input-group"><span class="input-group-addon">কেজি</span><input type="number" name="weight" id="weight" value="<?php print $weight; ?>" onkeyup="calculate_total();" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>				

<?php
	if(!empty($fetch_list['bag'])){
		$bag = addslashes($fetch_list['bag']);
	}elseif(!empty($_POST['bag'])){
		$bag = addslashes($_POST['bag']);
	}else{
		$bag = '';
	}
?>

<tr>
  <th>সংখ্যা</th>
  <td><div class="input-group"><span class="input-group-addon">বস্তা</span><input type="number" name="bag" id="bag" value="<?php print $bag; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>


<?php
	if(!empty($fetch_list['price'])){
		$price = addslashes($fetch_list['price']);
	}elseif(!empty($_POST['price'])){
		$price = addslashes($_POST['price']);
	}else{
		$price = '';
	}
?>

<tr>
  <th> মূল্য / দর </th>
  <td><div class="input-group"><span class="input-group-addon">TK</span><input type="number" name="price" id="price" onkeyup="calculate_total();" value="<?php print $price; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>	

<?php
	if(!empty($fetch_list['total_price'])){
		$total_price = addslashes($fetch_list['total_price']);
	}elseif(!empty($_POST['total_price'])){
		$total_price = addslashes($_POST['total_price']);
	}else{
		$total_price = '';
	}
?>

<tr>
  <th> মোট টাকা</th>
  <td><div class="input-group"><span class="input-group-addon">TK</span><input type="number" name="total_price" id="total_price" value="<?php print $total_price; ?>" readonly class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>				

<?php
	if(!empty($fetch_list['bag_amount'])){
		$bag_amount = addslashes($fetch_list['bag_amount']);
	}elseif(!empty($_POST['bag_amount'])){
		$bag_amount = addslashes($_POST['bag_amount']);
	}else{
		$bag_amount = '';
	}
?>

<tr>
  <th> বস্তার টাকা </th>
  <td><div class="input-group"><span class="input-group-addon">TK</span><input type="number" value="<?php print $bag_amount; ?>" name="bag_amount" id="bag_amount" value="<?php print $bag_amount; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<?php
	if(!empty($fetch_list['labour'])){
		$labour = addslashes($fetch_list['labour']);
	}elseif(!empty($_POST['labour'])){
		$labour = addslashes($_POST['labour']);
	}else{
		$labour = '';
	}
?>

<tr>
  <th> লেবার টাকা </th>
  <td><div class="input-group"><span class="input-group-addon">TK</span><input type="number" value="<?php print $labour; ?>" name="labour" id="labour" value="<?php print $labour; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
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
  <th>ট্রান্সপোর্টের  নাম</th>
  <td><select required class="form-control input-sm select2" style="width:100%" id="transport_id" name="transport_id">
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

<?php
	if(!empty($fetch_list['date'])){
		$date = date("m/d/Y",strtotime($fetch_list['date']));
	}elseif(!empty($_POST['date'])){
		$date = date("m/d/Y",strtotime($_POST['date']));
	}else{
		$date = date("m/d/Y");
	}
?>

<tr>
  <th> তারিখ</th>
  <td><input readonly type="text" class="form-control input-sm" value="<?php print $date; ?>" name="date" id="date" data-provide="datepicker" data-date-start-date="01-01-2011" data-date-end-date="0d"></td>
</tr>

<?php
	if(!empty($fetch_list['particular'])){
		$particular = date("m/d/Y",strtotime($fetch_list['particular']));
	}elseif(!empty($_POST['particular'])){
		$particular = date("m/d/Y",strtotime($_POST['particular']));
	}else{
		$particular = date("m/d/Y");
	}
?>

<tr>
    <th>পেমেন্ট সময়</th>
	<td><input readonly type="text" class="form-control input-sm" value="<?php print $particular ?>" name="datepicker2" id="datepicker2" data-provide="datepicker" data-date-start-date="0d"></td>
</tr>

<tr>
	<td colspan="4"><input type="button" id="submit" onclick="supplier_cart();" class="btn btn-primary" value="<?php if(!empty($_GET['id'])){ ?>Update Data<?php }else{ ?>Save Data<?php } ?>"></td>
</tr>	

</tbody>
</table>

<table id="table" class="table table-hover table-condensed table-striped table-bordered">
<tbody>

<?php
	if(!empty($fetch_list['challan_no'])){
		$challan_no = addslashes($fetch_list['challan_no']);
	}elseif(!empty($_POST['challan_no'])){
		$challan_no = addslashes($_POST['challan_no']);
	}else{
		$challan_no = '';
	}
?>

<tr>
  <th> চালান নং </th>
  <td><input readonly type="text" class="form-control input-sm" placeholder="Click Hare To Create Challan No" <?php if(empty($_GET['previous_challan'])){ ?> onfocus="fn_auto_inv()" <?php } ?> id="challan_no" value="<?php print $challan_no; ?>"></td>
 
  <th><input type="button" id="submit2" onclick="final_delivery_cart();" class="btn btn-success" value="Final Now"></th>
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