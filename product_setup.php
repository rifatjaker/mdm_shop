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
   <?php  include("admin_nav.php"); ?>
    <!-- /.sidebar -->
  </aside>


<script language="javascript">
function add_product(){
//get the VALUE
var order_id = $('#pre_id').val(); // only for edit
var product_name = $('#product_name').val();
var per_bag = $('#per_bag').val();
var product_type = $('#product_type').val();
var other_ledger_id = $('#other_ledger_id').val();

// VALIDATION	
if(product_name==''){ alert("দয়া করে  - পণ্যের নাম লিখুন"); $('#product_name').focus(); return false; }
if(per_bag==''){ alert("দয়া করে - পণ্যের প্রতি ব্যাগ কেজি লিখুন"); $('#per_bag').focus(); return false; }
if(product_type==''){ alert("দয়া করে  - পণ্যের ধরন সিলেক্ট করুন"); $('#product_type').focus(); return false; }
if(other_ledger_id==''){ alert("দয়া করে  - পণ্যের Ledger Head সিলেক্ট করুন"); $('#other_ledger_id').focus(); return false; }

// BEFORE RESPONSE
$('#submit').val('Please Wait...');
document.getElementById('submit').disabled=true;

//use ajax to run the check
$.post("action_product_setup.php", { order_id: order_id, product_name: product_name,product_type: product_type, per_bag: per_bag,other_ledger_id: other_ledger_id },
function(result){
	if(result == 1){ //alert(result);
		alert("New product Successfully taken !!");
		//Form Value Clear
		$('#product_name').val('');
		$('#per_bag').val('');
		$('#submit').val('Save Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_product_setup.php?profile_id="+order_id,function(){
			$('#example1').DataTable();
		});
	}else if(result == 2){ 
		//alert(result);
		alert("Update is Success !!");
		$('#submit').val('Update Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_product_setup.php?profile_id="+order_id,function(){
			$('#example1').DataTable();
		});
		
	}else if(result == 3){
		alert("Sorry !! Duplicate Product Name ** " + product_name + " ** ");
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
$.post("action_product_setup.php", { delete_id: delete_id },
function(result){
	if(result == 5){ //alert(result);
		alert("DELETE is :: Success !!");
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_product_setup.php",function(){
			$('#example1').DataTable();
		});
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

$query = $conn->prepare("SELECT * FROM `product_setup` WHERE `id` = '".$_GET['profile_id']."' "); 
$query->execute();
$fetch_list = $query->fetch(PDO::FETCH_ASSOC);

}
?>				

  
  
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
          <a href="product_setup.php"><font color="green"><b>পণ্য সেটাপ  </b></font> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="admin.php"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
        <li><a href="product_setup.php">  পণ্য সেটাপ</a></li>

      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      
	        <!-- Default box -->
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title"></h3>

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
if(!empty($fetch_list['product_name'])){
	$product_name = addslashes($fetch_list['product_name']);
}elseif(!empty($_POST['product_name'])){
	$product_name = addslashes($_POST['product_name']);
}else{
	$product_name = '';
}
?>

<tr>
	<th><b>পণ্যের নাম </b></th>
	<td colspan=2><input autofocus required type="text" class="form-control input-sm" name="product_name" id="product_name" value="<?php print $product_name; ?>"></td>
</tr>

<?php
if(!empty($fetch_list['per_bag'])){
	$per_bag = addslashes($fetch_list['per_bag']);
}elseif(!empty($_POST['per_bag'])){
	$per_bag = addslashes($_POST['per_bag']);
}else{
	$per_bag = '';
}
?>

<tr>
	<th><b>প্রতি ব্যাগ কেজি </b></th>
	<td colspan=2><input required type="text" class="form-control input-sm" name="per_bag" id="per_bag" value="<?php print $per_bag; ?>"></td>
</tr>				

<?php
if(!empty($fetch_list['product_type'])){
	$product_type = addslashes($fetch_list['product_type']);
}elseif(!empty($_POST['product_type'])){
	$product_type = addslashes($_POST['product_type']);
}else{
	$product_type = 'তৈরিকৃত পণ্য';
}
?>

<tr>
	<th><b>পণ্যের ধরন </b></th>
	<td><select class="form-control select2" name="product_type" id="product_type">
			<?php /*<?php if($product_type=='কাঁচামাল পণ্য'){ ?> selected <?php } ?>value="কাঁচামাল পণ্য">কাঁচামাল পণ্য</option> */ ?>
			<option <?php if($product_type=='তৈরিকৃত পণ্য'){ ?> selected <?php }?>value="তৈরিকৃত পণ্য">তৈরিকৃত পণ্য</option>
	</select>
</tr>


<?php
if(!empty($fetch_list['other_ledger_id'])){
	$other_ledger_id = addslashes($fetch_list['other_ledger_id']);
}elseif(!empty($_POST['other_ledger_id'])){
	$other_ledger_id = addslashes($_POST['other_ledger_id']);
}else{
	$other_ledger_id = '';
}
?>

<tr>
	<th align="right">অন্যান্য খাতের নাম</th>
	<td><select required name="other_ledger_id" id="other_ledger_id" class="form-control input-sm">
	
		<option value="">--- Select One --</option>
		
<?php 
$qry = $conn->prepare("SELECT * FROM `other_co_in_setup` WHERE `subject_name` IN ('খরিদ ও বিক্রি') ORDER BY `c_name` ASC");
$qry->execute();
$query=$qry->fetchAll(PDO::FETCH_ASSOC);
foreach($query AS $fetch){
?>

	<option <?php if($other_ledger_id == $fetch['id']){ ?> selected <?php } ?> value="<?php print $fetch['id']; ?>"> <?php print $fetch['c_name']; ?> (<?php print $fetch['id']; ?>)</option>

<?php	
	} // WHILE
?>
	</select></td>
</tr>

<tr>	
	<td></td>
	<td><input type="button" id="submit" class="btn btn-primary" onclick= "add_product();" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update data"; }else{ print "Save data"; } ?>">
	</td>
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
                <h3 class="box-title"><b><font color="green">পণ্যের  তালিকা </font></b></h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-default btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
      
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
				<div class="table-responsive" id="load_cart_list">
            <?php include("list_product_setup.php") ?>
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
