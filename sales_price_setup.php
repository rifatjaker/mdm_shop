<?php include("auth.php"); ?>
<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<?php include ("header.php"); ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
<?php  include("top_header.php"); ?>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
      <!-- sidebar menu: : style can be found in sidebar.less -->
     <?php include("admin_nav.php");?>
    <!-- /.sidebar -->
  </aside>

<script language="javascript">
function add_product(){
//get the VALUE
var order_id = $('#pre_id').val(); // only for edit
var product_id = $('#product_id').val();
var price = $('#price').val();

// VALIDATION	
if(product_id==''){ alert("দয়া করে পণ্যের নাম - সিলেক্ট করুন"); $('#product_id').focus(); return false; }
if(price==''){ alert("দয়া করে - মূল্য লিখুন"); $('#price').focus(); return false; }

// BEFORE RESPONSE
$('#submit').val('Please Wait...');
document.getElementById('submit').disabled=true;

//use ajax to run the check
$.post("action_sales_price_setup.php", { order_id: order_id, product_id: product_id,price: price},
function(result){
	if(result == 1){ //alert(result);
		alert("Add New price is Success !!");
		//Form Value Clear
		$('#price').val('');
		$('#submit').val('Save Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_sales_price.php?profile_id="+order_id);
		$('#example1').DataTable();
	}else if(result == 2){ //alert(result);
		alert("Update is Success !!");
		$('#submit').val('Update Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_sales_price.php?profile_id="+order_id);
		$('#example1').DataTable();
	}else if(result == 3){
		alert("Sorry !! Duplicate Product Price");
		document.getElementById('submit').disabled=false;
		if(order_id==''){
			$('#submit').val('Save Data');
		}else{
			$('#submit').val('Update Data');
		}	
	}else{
		alert(result);
	}
});
}

// DELETE CART
function delete_product_cart(delete_id,product_info){
var x = window.confirm("Are you sure to delete Product ** " + product_info + " ** ?");
if(x){
//use ajax to run the check
//document.getElementById('load_cart_list').innerHTML = 'Loading.....';
$.post("action_sales_price_setup.php", { delete_id: delete_id },
function(result){
	if(result == 5){ 
		//alert(result);
		alert("DELETE is :: Success !!");
		//$("#load_cart_list").load("list_sales_price.php");
		//$('#example1').DataTable();
		$('#tr'+delete_id).hide(2000);
	}else{
		alert(result);
	}
});
}else{
	// do nothing
}
}
</script>

			
<?php 
if(!empty($_GET['profile_id'])){

$query = $conn->prepare("SELECT * FROM `sales_price_setup` WHERE `id` = '".$_GET['profile_id']."' "); 
$query->execute();
$fetch_list = $query->fetch(PDO::FETCH_ASSOC);

}
?>				

  
  
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
          <a href="sales_price_setup.php"><font color="green"> <b> বিক্রয় মূল্য সেটাপ  </b></font> </a>
     </h1>
      <ol class="breadcrumb">
        <li><a href="admin.php"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
        <li><a href="sales_price_setup.php">  বিক্রয় মূল্য সেটাপ</a></li>

      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      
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

<input type="hidden" id="pre_id" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print $_GET['profile_id']; } ?>">

<div class="table-responsive">

<table class="table table-hover table-condensed table-striped table-bordered">
<tbody> 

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
	<th><b>পণ্যের নাম </b></th>
	<td><select class="form-control select2" style="width:100%" id="product_id" name="product_id">
				<option value="">সিলেক্ট করুন</option>
		<?php 
			$name = $conn->prepare("SELECT * FROM `product_setup` ORDER BY `product_name` ASC");
			$name->execute();
			$fach_name = $name->fetchAll(PDO::FETCH_ASSOC);
			foreach($fach_name AS $result_name){  
			?>
				<option <?php if($product_id==$result_name['id']){ ?> selected <?php } ?> value="<?php print $result_name['id']; ?>"> <?php print "$result_name[product_name]"; ?></option>
		<?php 
			} 
		?>
		
	   </select></td>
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
	<th><b>মূল্য (প্রতি কেজি বস্তা)  </b></th>
	<td><input required type="number" class="form-control input-sm" name="price" id="price" value="<?php print $price; ?>"></td>
</tr>	
	
<tr>
	<td colspan=2><input type="button" id="submit" class="btn btn-primary" onclick= "add_product();" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update data"; }else{ print "Save data"; } ?>"></td>
</tr>
</tbody>
</table>  

</div>

        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->
	  
	  
	  <div class="row">
        <div class="col-xs-12">


	  <div class="row-fluid sortable">	
          <div class="box  box-solid">
              <div class="box-header with-border">
                <h3 class="box-title"> <font color="green"> <b> বিক্রয় মূল্য   তালিকা </b></font> </h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-default btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
      
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
				<div class="table-responsive" id="load_cart_list">
            <?php  include("list_sales_price.php") ?>
                  </div>
            </div>
            <!-- /.box-body -->
          </div>
        </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include("footer.php"); ?>
  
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
