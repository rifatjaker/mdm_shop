<?php include ("auth.php") ?>
<!DOCTYPE html>
<html>
<?php include ("header.php") ?>
<?php include ("db.php") ?>

<body class="hold-transition skin-blue sidebar-collapse sidebar-mini">
<div class="wrapper">

<header class="main-header">
<?php include("top_header.php") ?>
</header>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
<?php include("admin_nav.php") ?>
<!-- /.sidebar -->
</aside>

<script>
function crashing_out_cart(){
//get the VALUE
var pre_id = $('#pre_id').val(); // FOR EDIT
var godown = $('#godown').val();
var product_id = $('#product_id').val();
var quantity = $('#quantity').val();
var weight = $('#weight').val();
var o_cost_id = $('#o_cost_id').val();
var labour_cost = $('#labour_cost').val();
var other_cost = $('#other_cost').val();
var particular = $('#particular').val();
var crashing_date = $('#datepicker').val();

// VALIDATION	
if(godown==''){ alert("Please Select : গোডাউনে নাম"); $('#godown').focus(); return false; }
if(product_id==''){ alert("Please Select : পণ্যের নাম"); $('#product_id').focus(); return false; }
if(quantity==''){ alert("Please Enter : সংখ্যা"); $('#quantity').focus(); return false; }
if(weight==''){ alert("Please Enter : ওজন"); $('#weight').focus(); return false; }
if(o_cost_id==''){ alert("Please Select : লেবার সর্দার"); $('#o_cost_id').focus(); return false; }
if(labour_cost==''){ alert("Please Enter : লেবার খরচ"); $('#labour_cost').focus(); return false; }
if(other_cost==''){ alert("Please Enter : অন্যান্য খরচ"); $('#other_cost').focus(); return false; }
if(particular==''){ alert("Please Enter : বিবরণ"); $('#particular').focus(); return false; }
if(crashing_date==''){ alert("Please Enter : তারিখ"); $('#crashing_date').focus(); return false; }

// BEFORE RESPONSE
$('#submit').val('Please Wait...');
document.getElementById('submit').disabled=true;

//use ajax to run the check
$.post("action_crashing_out.php", { pre_id: pre_id,product_id: product_id,quantity: quantity,weight: weight,crashing_date: crashing_date,godown: godown,o_cost_id: o_cost_id,labour_cost: labour_cost,other_cost: other_cost,particular: particular },
function(result){
if(result == 1){ //alert(result);
	alert("Crashing cart is :: Success !!");
	//Form Value Clear
	//$('#godown').val('').select2();
	$('#product_id').val('').select2();
	$('#quantity').val('');
	$('#o_cost_id').val('').select2();
	$('#weight').val('');
	$('#labour_cost').val('');
	$('#other_cost').val('');
	$('#particular').val('');
	$('#submit').val('Save Data');
	document.getElementById('submit').disabled=false;
	document.getElementById('load_cart_list').innerHTML = 'Loading.....';
	$("#load_cart_list").load("list_crashing_out.php");
}else if(result == 2){ //alert(result);
	alert("Crashing update is :: Success !!");
	$('#submit').val('Update Data');
	document.getElementById('submit').disabled=false;
	document.getElementById('load_cart_list').innerHTML = 'Loading.....';
	$("#load_cart_list").load("list_crashing_out.php");
}else{
	alert(result);
}
});
}

// DELETE CART
function delete_crashing_cart(delete_id,crashing_out,quantity){
var x = window.confirm("Are you sure to delete " + crashing_out + " and Qty: " + quantity + " ?");
if(x){
//use ajax to run the check
$.post("action_crashing_out.php", { delete_id: delete_id },
function(result){
	if(result == 5){ //alert(result);
		alert("Crashing DELETE is :: Success !!");
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_crashing_out.php");
	}else{
		alert(result);
	}
});
}else{}
}
</script>			
	
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
<a href="crashing_out.php"><font color="green"><b>  ক্র্যাশিং আউট</b></font></a>
  </h1>
  <ol class="breadcrumb">
	<li><a href="admin.php"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
	<li><a href="crashing_out.php">  ক্র্যাশিং আউট</a></li>

  </ol>
</section>

<!-- Main content -->
<section class="content">

<?php 
if(!empty($_GET['id'])){

$query = $conn->prepare("SELECT * FROM `crashing_out` WHERE `id` = '".$_GET['id']."' "); 
$query->execute();
$result_crashing_out = $query->fetch(PDO::FETCH_ASSOC);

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

<!-- /.box-body -->
<div class="box-footer">

<form>

<input type="hidden" id="pre_id" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print $_GET['id']; } ?>">

<table id="example1" class="table table-bordered table-striped">
	
<tbody> 

<?php
if(!empty($result_crashing_out['godown'])){
	$godown = addslashes($result_crashing_out['godown']);
}else{
	$godown = '';
}
?>
	
<tr>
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

<?php
if(!empty($result_crashing_out['product_id'])){
	$product_id = addslashes($result_crashing_out['product_id']);
}else{
	$product_id = '';
}
?>

<tr>
	<th>পণ্যের নাম</th>
	<td><select class="form-control select2" style="width:100%" id="product_id" name="product_id" onchange="fn_per_bag()">
				<option value="">সিলেক্ট করুন</option>
		<?php 
			$name = $conn->prepare("SELECT * FROM `product_setup` WHERE `product_type` = 'তৈরিকৃত পণ্য' ORDER BY `product_name` ASC");
			$name->execute();
			$fach_crashing_out = $name->fetchAll(PDO::FETCH_ASSOC);
			foreach($fach_crashing_out AS $result_name){  
			?>
				<option <?php if($product_id==$result_name['id']){ ?> selected <?php } ?> value="<?php print $result_name['id']; ?>"> <?php print "$result_name[product_name]"; ?></option>
		<?php } ?>
		
	   </select></td>
</tr>

<script>
// get per bag
function fn_per_bag(){
	var product_id = $('#product_id').val();
	//use ajax to run the check
	$.post("page_nav.php", { per_bag_p_id: product_id },
	function(result){ 
		document.getElementById('per_bag').value = result['per_bag'];
	});
}
</script>

<tr>
	<th>প্রতি ব্যাগ</th>
	<td>
		<div class="input-group"><span class="input-group-addon">কেজি</span><input readonly class="form-control input-sm" type="number" name="per_bag" id="per_bag"><span class="input-group-addon">.00</span></div>
	</td>
</tr>

<script>
function bag_calculate(){
	var per_bag  = parseFloat(document.getElementById("per_bag").value);
	var quantity = parseFloat(document.getElementById("quantity").value);
	document.getElementById("weight").value = per_bag * quantity;
}
</script>

<?php
if(!empty($result_crashing_out['quantity'])){
	$quantity = addslashes($result_crashing_out['quantity']);
}else{
	$quantity = '';
}
?>

<tr>
	<th>সংখ্যা</th>
	<td>
		<div class="input-group"><span class="input-group-addon">বস্তা</span> <input class="form-control input-sm" type="number" step="0.01" name="quantity" id="quantity" value="<?php print $quantity; ?>" onkeyup="bag_calculate()">
		 <span class="input-group-addon">.00</span></div>
	</td>
</tr>

<?php
	if(!empty($result_crashing_out['weight'])){
		$weight = addslashes($result_crashing_out['weight']);
	}else{
		$weight = '';
	}
?>

<tr>
	<th>ওজন</th>
	<td><div class="input-group"><span class="input-group-addon">কেজি</span><input type="number" name="weight" id="weight" step="0.01" value="<?php print $weight; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<?php
if(!empty($result_crashing_out['o_cost_id'])){
	$o_cost_id = addslashes($result_crashing_out['o_cost_id']);
}else{
	$o_cost_id = '';
}
?>

<tr>
	<th>লেবার সর্দার</th>
	<td><select id="o_cost_id" name="o_cost_id" required class="form-control input-sm">

			<option value="">সিলেক্ট করুন</option>

		<?php 
			$qry = $conn->prepare("SELECT * FROM `other_co_in_setup` WHERE `subject_name` IN ('খোরাকী খাতে') ORDER BY `c_name` ASC ");
			$qry->execute();
			$query=$qry->fetchAll(PDO::FETCH_ASSOC);
			foreach($query AS $fetch){
		?>
			<option <?php if($o_cost_id==$fetch['id']){ ?> selected <?php } ?> value=<?php print $fetch['id']; ?>"> <?php print $fetch['c_name']; ?></option>";

		<?php
			}
		?>		
	</select></td>
</tr>

<?php
	if(!empty($result_crashing_out['labour_cost'])){
		$labour_cost = addslashes($result_crashing_out['labour_cost']);
	}else{
		$labour_cost = '';
	}
?>

<tr>
	<th>লেবার খরচ</th>
	<td><div class="input-group"><span class="input-group-addon">টাকা</span><input type="number" name="labour_cost" id="labour_cost" step="0.01" value="<?php print $labour_cost; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>

<?php
	if(!empty($result_crashing_out['other_cost'])){
		$other_cost = addslashes($result_crashing_out['other_cost']);
	}else{
		$other_cost = '';
	}
?>

<tr>
	<th>অন্যান্য খরচ</th>
	<td><div class="input-group"><span class="input-group-addon">টাকা</span><input type="number" name="other_cost" id="other_cost" step="0.01" value="<?php print $other_cost; ?>" class="form-control input-sm"><span class="input-group-addon">.00</span></div></td>
</tr>


<?php
	if(!empty($result_crashing_out['particular'])){
		$particular = addslashes($result_crashing_out['particular']);
	}else{
		$particular = '';
	}
?>

<tr>
	<th>বিবরণ</th>
	<td><textarea class="form-control input-sm" name="particular" id="particular"style="width:100%"><?php print $particular; ?></textarea></td>
</tr>

<?php
if(!empty($result_crashing_out['date'])){
	$date = date_create($result_crashing_out['date']);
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
	<td colspan=4 style="text-align:right;"><input type="button" id="submit" onclick="crashing_out_cart();" class="btn btn-primary" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){?>Update Data <?php }else{ ?>Save Data<?php } ?>"></td>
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
<h3 class="box-title"> <font color="green"><b>ক্র্যাশিং আউট তালিকা - <?php print date("d-M-Y"); ?> </b></font></h3>

<div class="box-tools pull-right">
<button type="button" class="btn btn-default btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
</button>

</div>
</div>
<!-- /.box-header -->

<div class="box-body" id="load_cart_list">
<div class="table-responsive">
<?php include('list_crashing_out.php'); ?>
</div>
</div>
<!-- /.box-body -->
</div>
<!-- /.box -->
</div>
<!-- /.col -->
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
<!-- Add the sidebar's background. This div must be placed
   immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->
<?php include("aljs.php") ?>
<!-- Page script -->

</body>
</html>