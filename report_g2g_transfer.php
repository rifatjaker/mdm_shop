<?php include("auth.php"); ?>
<!DOCTYPE html>
<html>
<?php include("db.php"); ?>
<?php include ("header.php"); ?>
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

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
       <a href="report_g2g_transfer.php"><font color="green"><b>  গোডাউন ট্রান্সফার রিপোর্ট  </b></font></a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"> গোডাউন ট্রান্সফার রিপোর্ট  </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	  
	 <div class="box">
         <!-- /.box-header -->
        <div class="box-body">
          <div class="row">
            <div class="col-md-12">
<div class="table-responsive">	

<form target="blink" action="report_g2g_transfer_details.php" method="GET">

<table class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>রিপোর্টের ধরণ</th>
	<td><select required class="form-control input-sm select2" style="width:100%" id="report_type" name="report_type">
			<option value=""> সিলেক্ট করুন </option>		
			<option value="গোডাউন ইন"> গোডাউন ইন </option>		
			<option value="গোডাউন আউট"> গোডাউন আউট </option>		
		</select>
	</td>
	
	<th>গোডাউনে নাম</th>
	<td><select required class="form-control input-sm select2" style="width:100%" id="godown" name="godown">
			<option value=""> সিলেক্ট করুন </option>
<?php
$qry_g = $conn->prepare("SELECT `panel` FROM `admins` GROUP BY `panel` ORDER BY `panel` ASC");
$qry_g->execute();
$fetch_g_list = $qry_g->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_g_list AS $result_g){  
?>
			<option value="<?php print $result_g['panel']; ?>"> <?php print "$result_g[panel]"; ?> </option>
<?php } ?>			
		</select>
	</td>
	
	<th>পণ্যের নাম</th>
	<td><select class="form-control select2" id="product_id" name="product_id">
			<option value="All"> All </option>
<?php 
$qry_product = $conn->prepare("SELECT * FROM `product_setup` WHERE `product_type`='কাঁচামাল পণ্য'");
$qry_product->execute();
$fatch_product_list = $qry_product->fetchAll(PDO::FETCH_ASSOC);
foreach($fatch_product_list AS $result_product){  
?>
			<option value="<?php print $result_product['id']; ?>"> <?php print "$result_product[product_name]"; ?> </option>
<?php } ?>
		</select>
	</td>
</tr>

<tr>
	<th>Date</th>
	<td><input type="date" required class="form-control input-sm" name="date" value="<?php print date("Y-m-d");?>"></td>

	<th>To</th>
	<td><input type="date" required class="form-control input-sm" name="to" value="<?php print date("Y-m-d");?>"></td>
	
	<th></th>
	<td></td>
</tr>

<tr>
	<td colspan="6"><input type="submit" name="submit" value="Search" class="btn btn-success"></td>
</tr>

</tbody>
</table>
</form>	
</div>
  
<!-- /.col -->
</div>
 <!-- /.row -->
</div> 


<div class="row">
<div class="col-md-12">
<div class="table-responsive">	

<h4>
	<font color="red"><b> গোডাউন ট্রান্সফার এডিট ও ডিলিট </b></font>
</h4>

<form action="report_g2g_transfer.php" method="GET">

<table class="table table-hover table-condensed table-striped table-bordered">
<tbody>
<tr>
	<th>Date</th>
	<td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date_from" value="<?php if(!empty($_GET['date_from'])){ print $_GET['date_from']; }else{ print date("Y-m-d"); } ?>">
	</div></td>

	<th>To</th>
    <td><div class="input-group date">
	  <div class="input-group-addon">
		<i class="fa fa-calendar"></i>
	  </div>
	<input type="date" required class="form-control input-sm" name="date_to" value="<?php if(!empty($_GET['date_to'])){ print $_GET['date_to']; }else{ print date("Y-m-d"); } ?>">
	</div></td>
</tr>

<tr>
	<td colspan="4"><input type="submit" name="submit" value="Search" class="btn btn-danger"></td>
</tr>

</tbody>
</table>
</form>


<?php  
if(!empty($_GET['date_from']) && !empty($_GET['date_to'])){ 
?> 

<script>
function delete_g2gt_invoice(delete_id,product_name){
	
	// confirm box
	var x = window.confirm("Are you sure to delete Godown Transfer " + product_name + " ? ");
	if(x){
		//use ajax to run the check
		$.post("action_g2gt.php", { delete_id: delete_id },function(result){
			if(result == 5){
				alert("Godown Transfer Product " + product_name + " Delete is :: Success !!");
				window.location.reload();
			}else{
				alert(result);
			}
		});
	}else{
		// do nothing
	}
}
</script>

<style>
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-hover table-condensed table-striped table-bordered">
<thead>
<tr>
	<th>তারিখ</th>
	<th>গোডাউনে নাম (হইতে)</th>
	<th>গোডাউনে নাম (পর্যন্ত)</th>
	<th>পণ্যের নাম</th>
	<th>সংখ্যা</th>
	<th>ওজন</th>
	<th>এডিট/ডিলিট</th>
</tr>
</thead>
<tbody>
<?php 
$qry = $conn->prepare("SELECT A.*, sum(A.`quantity`) AS `quantity`, sum(A.`weight`) AS `weight`,B.`product_name` FROM `godown_to_godown_transfer` A LEFT JOIN `product_setup` B ON (A.`product_id` = B.`id`) WHERE A.`date` BETWEEN '".$_GET['date_from']."' AND '".$_GET['date_to']."' GROUP BY A.`product_id` ORDER BY A.`id` ASC");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list AS $fetch){ 
?>
<tr>
    <td style="text-align:left;"> <?php print date("d-m-Y",strtotime($fetch['date'])); ?> </td>
	<td style="text-align:left;"><?php print $fetch['godown']; ?></td>
	<td style="text-align:left;"><?php print $fetch['godown2']; ?></td>
	<td style="text-align:left;"><?php print $fetch['product_name']; ?></td>
	<td style="text-align:right;"><?php print number_format($fetch['quantity'],2,'.',''); ?></td>
	<td style="text-align:right;"><?php print number_format($fetch['weight'],2,'.',''); ?></td>
	<td style="text-align:center;">
	<?php if($fetch_operator['can_edit']=='1'){ ?>
		<a target="blink" title="EDIT" class="btn btn-info" href="godown_to_godown_transfer.php?id=<?php print $fetch['id']; ?>&q=update">
			<i class="fa fa-edit"></i>  
		</a>
	<?php } ?>
	
	<?php if($fetch_operator['can_delete']=='1'){ ?>
		<a title="Full Challan DELETE" class="btn btn-danger" href="javascript:delete_g2gt_invoice('<?php print $fetch['id']; ?>','<?php print $fetch['product_name']; ?>');">
			<i class="fa fa-trash-o"></i> 
		</a>
	<?php } ?>	
	</td>
</tr>
<?php } //while ?>
</tbody>
</table>
<?php } // form validation ?>

</div>

<!-- /.col -->
</div>
 <!-- /.row -->
</div>

     
</div>      
</div>      

	
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php include ("footer.php") ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
<?php// include("change.php")?>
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
