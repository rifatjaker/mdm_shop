<?php
require_once('auth.php');
include("db.php");

if(!empty($_GET['id'])){ 
	$qry = $conn->prepare("SELECT * FROM `other_co_in_setup` WHERE `id` = '$_GET[id]' ");
	$qry->execute();
	$fetch_member = $qry->fetch(PDO::FETCH_ASSOC); 
}
?>       
<!DOCTYPE html>
<html>
<?php include("header.php"); ?>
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
           <a href="others.php"> অন্যান্য অ্যাকাউন্ট খোলা &raquo;&raquo; <?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> অন্যান্য অ্যাকাউন্ট খোলা</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	
	<!-- SELECT2 EXAMPLE -->
      <div class="box box-default">


<?php   
if(!empty($_POST['submit']) and $_POST['submit']=='Save Data'){


## INSERT    
$sql = $conn->exec("INSERT INTO `other_co_in_setup` 
(
	`id`,
	`subject_name`,
	`c_name`,
	`address`,
	`mobile`,
	`poster`,
	`credit`,
	`category`,
	`flag`,
	`key_word`
) 
VALUES
(
	'0',
	'".addslashes(trim($_POST['subject_name']))."',
	'".addslashes(trim($_POST['c_name']))."',
	'".addslashes(trim($_POST['address']))."',
	'".addslashes(trim($_POST['mobile']))."',
	'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."',
	'".addslashes(trim($_POST['credit']))."',
	'".addslashes(trim($_POST['category']))."',
	'0',
	'".addslashes(trim($_POST['key_word']))."'
) ");	

if($sql){
?>
<script> 
	alert("Add Receive / Payment Voucher A/c:- Successfully Done !!"); 
	location.replace("setup_vouchers.php?menu=7"); 
</script>
<?php 
}else{
?>
<script> 
	alert("Add Receive / Payment Voucher A/c:- Save Failed"); 
</script>	
<?php }

}else if(!empty($_POST['submit']) and $_POST['submit']=='Update Data'){	

# UPDATE DATA								
$sql = $conn->prepare("UPDATE `other_co_in_setup` 

SET 
	`subject_name` = '".addslashes(trim($_POST['subject_name']))."',
	`c_name` = '".addslashes(trim($_POST['c_name']))."',
	`address` = '".addslashes(trim($_POST['address']))."',
	`mobile` = '".addslashes(trim($_POST['mobile']))."',
	`credit` = '".addslashes(trim($_POST['credit']))."',
	`category` = '".addslashes(trim($_POST['category']))."',
	`key_word` = '".addslashes(trim($_POST['key_word']))."'

WHERE `id` = '".addslashes(trim($_POST['id']))."' "); 
$sql->execute();

if($sql){ 
?>
<script> 
	alert("Update Receive / Payment Voucher A/c:- Successfully Done !!"); 
	window.location="setup_vouchers.php?menu=7&id=<?php print $_POST['id']; ?>&submit=Search&q=update"; 
</script>
<?php
}else{ 
?>
<script> alert("Update Receive / Payment Voucher A/c:- Form Save Failed."); </script>
<?php
	}	
	
} // UPDATE END
?>	
	
	
<script language="javascript">
function confirmtest(id,filename){ 
	var x = window.confirm("Are you sure to delete it?")
	if(x){
		location.replace('setup_vouchers.php?menu=7&do=delete&confirm=yes&id=' + id + '&page=' + filename);
	}else{
	 
	}
}
</script>


<?php
if(!empty($_GET['do']) and $_GET['do'] == 'delete' and !empty($_GET['confirm']) and $_GET['confirm'] == 'yes' and !empty($_GET['id'])){
	
$qry = $conn->prepare("delete from `other_co_in_setup` where `id` = '".addslashes($_GET['id'])."' ");
$qry->execute();
?>

<script>
	alert('Delete Receive / Payment Voucher A/c:- Successfully Done');
	location.replace('setup_vouchers.php?menu=7');
</script>
        
<?php } ?>

<!-- /.box-header -->
<div class="box-body">
<div class="row">
<div class="col-md-12">
<div class="table-responsive">

<form role="form" action="setup_vouchers.php?menu=7" method="post">

<input type="hidden" name="id" value="<?php if(!empty($_GET['id'])){ print $_GET['id']; } ?>">

<table class="table table-hover table-condensed table-striped table-bordered">

<?php
	if(!empty($fetch_member['subject_name'])){
		$subject_name = addslashes($fetch_member['subject_name']);
	}elseif(!empty($_POST['subject_name'])){
		$subject_name = addslashes($_POST['subject_name']);
	}else{
		$subject_name = '';
	}
?>

<tr>
	<th align="right">খাতের নাম:</th>
	<td><input required class="form-control input-sm" type="text" name="subject_name" id="s_khat" 
	value="<?php print $subject_name; ?>" autofocus /></td>
    
<?php
	if(!empty($fetch_member['c_name'])){
		$c_name = addslashes($fetch_member['c_name']);
	}elseif(!empty($_POST['c_name'])){
		$c_name = addslashes($_POST['c_name']);
	}else{
		$c_name = '';
	}
?>

	<th align="right">অ্যাকাউন্টের নাম:</th>
	<td><input required class="form-control input-sm" type="text" name="c_name" id="s_name" 
	value="<?php print $c_name; ?>" /></td>
</tr>


<?php
	if(!empty($fetch_member['address'])){
		$address = addslashes($fetch_member['address']);
	}elseif(!empty($_POST['address'])){
		$address = addslashes($_POST['address']);
	}else{
		$address = '';
	}
?>
        
<tr>	
	<th align="right">ঠিকানা:</th>
	<td><input class="form-control input-sm" type="text" name="address" id="s_address" value="<?php print $address; ?>" /></td>
    
<?php
	if(!empty($fetch_member['mobile'])){
		$mobile = addslashes($fetch_member['mobile']);
	}elseif(!empty($_POST['mobile'])){
		$mobile = addslashes($_POST['mobile']);
	}else{
		$mobile = '';
	}
?>

	<th align="right">মোবাইল নাম্বার: </th>
	<td><input class="form-control input-sm" type="text" name="mobile" id="mobile" value="<?php print $mobile; ?>" /></td>
</tr>
		
<?php
	if(!empty($fetch_member['credit'])){
		$credit = addslashes($fetch_member['credit']);
	}elseif(!empty($_POST['credit'])){
		$credit = addslashes($_POST['credit']);
	}else{
		$credit = '0.00';
	}
?>
        
<tr>	
	<th align="right">ক্রেডিট লিমিট:</th>
	<td><input type="number" name="credit" id="amount" class="form-control input-sm" value="<?php print $credit; ?>" /></td>
	
    	
<?php
	if(!empty($fetch_member['category'])){
		$category = addslashes($fetch_member['category']);
	}elseif(!empty($_POST['category'])){
		$category = addslashes($_POST['category']);
	}else{
		$category = '';
	}
?>
        
	<th align="right">ক্যাটাগরি:</th>
	<td><select required class="form-control input-sm" name="category" id="category">
		<option value="">--- Select One ---</option>
		<option <?php if($category == 'debit'){ ?> selected <?php } ?> value="debit"> Receive </option>
		<option <?php if($category == 'credit'){ ?> selected <?php } ?> value="credit"> Payment </option>
		<option <?php if($category == 'all'){ ?> selected <?php } ?> value="all"> All </option>
	</select></td>
</tr>

<?php
	if(!empty($fetch_member['key_word'])){
		$key_word = addslashes($fetch_member['key_word']);
	}elseif(!empty($_POST['key_word'])){
		$key_word = addslashes($_POST['key_word']);
	}else{
		$key_word = '';
	}
?>

<tr>
	<th align="right"> বার্ষিক সমাপনী খাতে:</th>
	<td><select required class="form-control input-sm" name="key_word" id="key_word">
		<option value="">--- Select One ---</option>
		<option <?php if($key_word == 'খরিদ ও বিক্রি'){ ?> selected <?php } ?> value="খরিদ ও বিক্রি">খরিদ ও বিক্রি</option>
		<option <?php if($key_word == 'বিবিধ খরচ'){ ?> selected <?php } ?> value="বিবিধ খরচ">বিবিধ খরচ</option>
		<option <?php if($key_word == 'বেতন'){ ?> selected <?php } ?> value="বেতন">বেতন</option>
	</select></td>
</tr>

<tr>
	<td colspan="4"><input type="submit" name="submit" class="btn btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /></td>
</tr>
</table>
</form>


<style type="text/css">
a{
text-decoration:none;
}
#example1 tr td { border:1px solid #CCCCCC; !important; }
#example1 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example1" class="table table-hover table-condensed table-striped table-bordered">

<thead>
<tr>
	<th style="text-align:center;" colspan="1"> Action </th>
	<th style="text-align:center;"> ID </th>
	<th style="text-align:center;"> Operator </th>
	<th style="text-align:center;"> Ledger Head </th>
	<th style="text-align:center;"> Account Name </th>
	<th style="text-align:center;"> Credit Limit </th>
	<th style="text-align:center;"> Category </th>
</tr>
</thead>

<tbody>

<?php   
$qry = $conn->prepare("SELECT A.*, B.`username` AS `username` FROM `other_co_in_setup` A JOIN `admins` B ON (A.`poster` = B.`id`) WHERE A.`id` NOT IN ('72','68') ORDER BY A.`subject_name` ASC ");
$qry->execute();
$fetch_list2 = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list2 AS $fetch){
?>                     
     
<tr>
	<td style="text-align:center;"> 
	<?php if($fetch_operator['can_edit'] == '1'){ ?> 
		<a class="btn btn-success btn-xs" href="setup_vouchers.php?id=<?php echo $fetch['id']; ?>&menu=7&q=update"> <i class="fa fa-edit"></i> </a> 
		&nbsp;&nbsp; 
	<?php } ?>
	<?php if($fetch_operator['can_delete'] == '1'){ ?> 
		<a class="btn btn-danger btn-xs" href="javascript:confirmtest('<?php echo $fetch['id']; ?>');"> <i class="fa fa-trash-o"></i> </a> 
	<?php } ?> </td>

	 <?php if(!empty($_GET['id']) and $_GET['id'] == $fetch['id']){ ?>
	<td style="color:#008000; font-weight:bold; font-size:14px; text-align:center;"><?php echo $fetch['id']; ?></td>
	<?php }else{ ?>
	<td style="text-align:center;"><?php echo $fetch['id']; ?></td>
	<?php } ?>

	<td style="text-align:left;"><?php echo $fetch['username']; ?></td>
	<td style="text-align:left;"><?php echo $fetch['subject_name']; ?></td>
	<td title="Address: <?php echo $fetch['address']; ?> and mobile: <?php echo $fetch['mobile']; ?>" style="text-align:left;"><?php echo $fetch['c_name']; ?></td>
	<td style="text-align:right;"><?php echo $fetch['credit']; ?></td>
	<td style="text-align:right;"><?php echo $fetch['category']; ?></td>
</tr>     


<?php } // while ?>
      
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
<?php include("footer.php"); ?>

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