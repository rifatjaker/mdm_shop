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
<script language="javascript">
function add_transport(){
//get the VALUE
var order_id = $('#pre_id').val(); // only for edit
var company_name = $('#company_name').val();
var proprietor_name = $('#proprietor_name').val();
var address = $('#address').val();
var mobile_no = $('#mobile_no').val();
var balance = $('#balance').val();

// VALIDATION	
if(company_name==''){ alert("দয়া করে কোম্পানীর নাম লিখুন"); $('#company_name').focus(); return false; }
if(proprietor_name==''){ alert("দয়া প্রোপাইটরের করে নাম লিখুন"); $('#proprietor_name').focus(); return false; }
if(address==''){ alert("দয়া করে  ঠিকানা লিখুন"); $('#address').focus(); return false; }
if(mobile_no==''){ alert("দয়া করে  মোবাইল নং লিখুন"); $('#mobile_no').focus(); return false; }
if(balance==''){ alert("দয়া করে বর্তমান ব্যালেন্স লিখুন"); $('#balance').focus(); return false; }

// BEFORE RESPONSE
$('#submit').val('Please Wait...');
document.getElementById('submit').disabled=true;

//use ajax to run the check
$.post("action_transport_setup.php", { order_id: order_id, company_name: company_name, proprietor_name: proprietor_name, address: address, mobile_no: mobile_no, balance: balance},
function(result){
	if(result == 1){ //alert(result);
		alert("Success !!");
		//Form Value Clear
		$('#company_name').val('');
		$('#proprietor_name').val('');
		$('#address').val('');
		$('#mobile_no').val('');
		$('#balance').val('');
		$('#submit').val('Save Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_transport_setup.php?profile_id="+order_id);
	}else if(result == 2){ //alert(result);
		alert("Success !!");
		$('#submit').val('Update Data');
		document.getElementById('submit').disabled=false;
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_transport_setup.php?profile_id="+order_id);
	}else if(result == 3){
		alert("Sorry !! Duplicate Transport Name ** " + product_name + " ** ");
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
function delete_trasport_cart(delete_id,trasport_info){
var x = window.confirm("Are you sure to delete Transport ** " + trasport_info + " ** ?");
if(x){
//use ajax to run the check
$.post("action_transport_setup.php", { delete_id: delete_id },
function(result){
	if(result == 5){ //alert(result);
		alert("DELETE is :: Success !!");
		document.getElementById('load_cart_list').innerHTML = 'Loading.....';
		$("#load_cart_list").load("list_transport_setup.php");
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

$query = $conn->prepare("SELECT * FROM `transport_setup` WHERE `id` = '".$_GET['profile_id']."' "); 
$query->execute();
$fetch_list = $query->fetch(PDO::FETCH_ASSOC);

}
?>	
  
  
  
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
           <a href="transport_setup.php"><font color="green"><b> ট্রান্সপোর্ট  সেটাপ </b></font> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="admin.php"><i class="fa fa-dashboard"></i> হোম পেইজ</a></li>
        <li><a href="transport_setup.php"> ট্রান্সপোর্ট  সেটাপ</a></li>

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
		<form action="transport_setup.php" method="post" enctype="multipart/form-data">
			
			<input type="hidden" id="pre_id" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print $_GET['profile_id']; } ?>">
				
			  <table class="table table-hover table-condensed table-striped table-bordered">
				<tbody> 
					<?php
						if(!empty($fetch_list['company_name'])){
							$company_name = addslashes($fetch_list['company_name']);
						}elseif(!empty($_POST['company_name'])){
							$company_name = addslashes($_POST['company_name']);
						}else{
							$company_name = '';
						}
					?>
		
						<tr>
							<th>কোম্পানীর নাম  </th>
							
							
							<td><input autofocus required type="text" class="form-control" name="company_name" id="company_name" value="<?php print $company_name; ?>"></td>
							<br>
					</tr>				

					<?php
						if(!empty($fetch_list['proprietor_name'])){
							$proprietor_name = addslashes($fetch_list['proprietor_name']);
						}elseif(!empty($_POST['proprietor_name'])){
							$proprietor_name = addslashes($_POST['proprietor_name']);
						}else{
							$proprietor_name = '';
						}
					?>
		
						<tr>
							<th>প্রোপাইটরের  নাম  </th>
							
							
							<td><input  required type="text" class="form-control" name="proprietor_name"  id="proprietor_name" value="<?php print $proprietor_name; ?>"></td>
							<br>
					</tr>
							
			       <?php
						if(!empty($fetch_list['address'])){
							$address = addslashes($fetch_list['address']);
						}elseif(!empty($_POST['address'])){
							$address = addslashes($_POST['address']);
						}else{
							$address = '';
						}
					?>
					  <tr>
							<th>ঠিকানা </th>
							<td><input required type="text" class="form-control" name="address" id="address" value="<?php print $address; ?>"></td>
							
					 </tr>	
			       <?php
						if(!empty($fetch_list['mobile_no'])){
							$mobile_no = addslashes($fetch_list['mobile_no']);
						}elseif(!empty($_POST['mobile_no'])){
							$mobile_no = addslashes($_POST['mobile_no']);
						}else{
							$mobile_no = '';
						}
					?>
							<tr>
							
							<th>মোবাইল নং</th>
							<td><input required type="number" class="form-control" name="mobile_no"  id="mobile_no" value="<?php print $mobile_no; ?>"></td>
							
							</tr>
				    <?php
						if(!empty($fetch_list['balance'])){
							$balance = addslashes($fetch_list['balance']);
						}elseif(!empty($_POST['balance'])){
							$balance = addslashes($_POST['balance']);
						}else{
							$balance = '';
						}
					?>   <tr>
							<th>বর্তমান ব্যালেন্স</th>
							<td><input type="number" class="form-control" name="balance" id="balance" value="<?php print $balance; ?>"></td>
							</tr>
							
						
							<td colspan="2"><input type="button" onclick="add_transport();" id="submit" class="btn btn-primary" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update data"; }else{ print "Save data"; } ?>"></td>
						   
				</table>  

			</form>   

        </div>
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->
	  
	  <div class="box">
            <div class="box-header">
              <h3 class="box-title"><font color="green"><b> ট্রান্সপোর্ট  তালিকা </b></font></h3>
          <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
              <i class="fa fa-minus"></i></button>
          </div>
		   </div>
            <!-- /.box-header -->
            <div class="box-body">
				<div class="table-responsive" id="load_cart_list">
		<?php include("list_transport_setup.php"); ?>		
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
