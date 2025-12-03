<?php include ("auth.php"); ?>
<!DOCTYPE html>
<html>
<?php include ("header.php"); ?>
<?php include ("db.php"); ?>

<body class="hold-transition skin-blue sidebar-mini">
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
function add_transport(){
	
	//get the VALUE
	var order_id = $('#pre_id').val(); // only for edit
	var vehicle_name = $('#vehicle_name').val();
	var driver_name = $('#driver_name').val();

	// VALIDATION	
	if(vehicle_name==''){ alert("দয়া করে গাড়ির নাম এবং অন্যান্য তথ্য লিখুন"); $('#vehicle_name').focus(); return false; }
	if(driver_name==''){ alert("দয়া করে গাড়ির নাম এবং অন্যান্য তথ্য লিখুন"); $('#driver_name').focus(); return false; }

	// BEFORE RESPONSE
	$('#submit').val('Please Wait...');
	document.getElementById('submit').disabled=true;

	//use ajax to run the check
	$.post("action_vehicle_setup.php", { order_id: order_id, vehicle_name: vehicle_name, driver_name: driver_name }, function(result){
		
		if(result == 1){
			
			alert("Success !!");
			$('#vehicle_name').val('');
			$('#submit').val('Save Data');
			document.getElementById('submit').disabled=false;
			document.getElementById('load_cart_list').innerHTML = 'Loading.....';
			$("#load_cart_list").load("list_of_truck.php?profile_id="+order_id);
			
		}else if(result == 2){
			
			alert("Success !!");
			$('#submit').val('Update Data');
			document.getElementById('submit').disabled=false;
			document.getElementById('load_cart_list').innerHTML = 'Loading.....';
			$("#load_cart_list").load("list_of_truck.php?profile_id="+order_id);
			
		}else if(result == 3){
			
			alert("Sorry !! Duplicate Vehicle Name ** " + product_name + " ** ");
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
function delete_vehicle_cart(delete_id,trasport_info){
	var x = window.confirm("Are you sure to delete vehicle ** " + trasport_info + " ** ?");
	if(x){
	$.post("action_vehicle_setup.php", { delete_id: delete_id }, function(result){
		if(result == 5){
			alert("Delete is :: Success !!");
			document.getElementById('load_cart_list').innerHTML = 'Loading.....';
			$("#load_cart_list").load("list_of_truck.php");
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

	$query = $conn->prepare("SELECT * FROM `truck_list` WHERE `id` = '".$_GET['profile_id']."' "); 
	$query->execute();
	$fetch_list = $query->fetch(PDO::FETCH_ASSOC);

}
?>	

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
           <a href="vehicle_setup.php"><font color="green"><b> গাড়ির নাম এবং অন্যান্য তথ্য </b></font> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="admin.php"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
        <li><a href="vehicle_setup.php"> ভেহিক্যাল সেটাপ</a></li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      
      <div class="box">
        <div class="box-footer">
		
		<form action="vehicle_setup.php" method="post" enctype="multipart/form-data">
			
			<input type="hidden" id="pre_id" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print $_GET['profile_id']; } ?>">
				
			  <table class="table table-hover table-condensed table-striped table-bordered">
				<tbody> 
					<?php
						if(!empty($fetch_list['name'])){
							$vehicle_name = addslashes($fetch_list['name']);
						}elseif(!empty($_POST['vehicle_name'])){
							$vehicle_name = addslashes($_POST['vehicle_name']);
						}else{
							$vehicle_name = '';
						}
					?>
						<tr>
							<th>গাড়ির নং</th>
							<td><input type="text" autofocus required class="form-control" name="vehicle_name" id="vehicle_name" value="<?php print $vehicle_name; ?>" /></td>
					<?php
						if(!empty($fetch_list['driver_name'])){
							$driver_name = addslashes($fetch_list['driver_name']);
						}elseif(!empty($_POST['driver_name'])){
							$driver_name = addslashes($_POST['driver_name']);
						}else{
							$driver_name = '';
						}
					?>		
							<th>চালকের নাম এবং মোবাইল নং</th>
							<td><input type="text" required class="form-control" name="driver_name" id="driver_name" value="<?php print $driver_name; ?>" /></td>
						</tr>
						<tr>
							<td colspan="4"><input type="button" onclick="add_transport();" id="submit" class="btn btn-primary" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update data"; }else{ print "Save data"; } ?>"></td>
						</tr> 
				</table>  
			</form>
        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->
	  
	  <div class="box">
            <div class="box-header">
              <h3 class="box-title"><font color="green"><b> গাড়ির তালিকা </b></font></h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
          </div>
		   </div>
            <!-- /.box-header -->
            <div class="box-body">
				<div class="table-responsive" id="load_cart_list">
					<?php include("list_of_truck.php"); ?>		
              </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
	
      <!-- /.row -->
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
