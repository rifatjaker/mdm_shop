<?php
require_once('auth.php');
include("db.php");

if(!empty($_GET['id'])){ 
	$sql = $conn->prepare("SELECT * FROM `bank_setup` WHERE `bank_id` = '$_GET[id]' "); 
	$sql->execute();
	$fetch_member = $sql->fetch(PDO::FETCH_ASSOC);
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
           <a href="bank.php"> ব্যাংক অ্যাকাউন্ট খোলা &raquo;&raquo; <?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?> </a>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>  হোম পেইজ </a></li>
        <li class="active"> ব্যাংক অ্যাকাউন্ট খোলা</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	
	<!-- SELECT2 EXAMPLE -->
      <div class="box box-default">
	
<?php   
if(!empty($_POST['submit']) and $_POST['submit']=='Save Data'){

## DUPLICATE DATA
$sql = $conn->prepare("SELECT * FROM `bank_setup` WHERE `account_no` = '".addslashes($_POST['account_no'])."' ");
$sql->execute();
if($sql->rowCount() > 0){ ?>
<script> alert("Sorry ! account number " + <?php echo $_POST['account_no']; ?> + " already exists."); </script>	
	
<?php }else{
	
## INSERT DATA   
$qry = $conn->exec("INSERT INTO `bank_setup` 
(
	`bank_id`,
	`bank_name`,
	`accounter_name`,
	`account_no`,
	`bank_branch`,
	`mobile_telphone_no`,
	`email_id`,
	`loger`
) 
VALUES
(
	'0',
	'".addslashes(trim($_POST['bank_name']))."',
	'".addslashes(trim($_POST['account_name']))."',
	'".addslashes(trim($_POST['account_no']))."',
	'".addslashes(trim($_POST['branch']))."',
	'".addslashes(trim($_POST['contactno']))."',
	'".addslashes(trim($_POST['emailid']))."',
	'".$_SESSION['MDMSHOP_MILLS_MANAGEMENT']."'
) ");	

if($qry){ ?>
<script> alert("Add New Bank Account is >> Successfully Done !!"); location.replace("setup_bank_info.php?menu=2"); </script>
<?php }else{ ?>
<script> alert("Save Failed"); </script>	
<?php }

	
	} // NUMBER OF ROWS

		
	}else if(!empty($_POST['submit']) and $_POST['submit']=='Update Data'){	
		

## DUPLICATE DATA
$sql = $conn->prepare("SELECT * FROM `bank_setup` WHERE `account_no` = '".addslashes($_POST['account_no'])."' ");
$sql->execute();
if($sql->rowCount() > 1){ ?>
<script> alert("Sorry ! account number " + <?php echo $_POST['account_no']; ?> + " already exists."); </script>	
<?php }else{


# UPDATE DATA								
$query_ms = $conn->prepare("UPDATE `bank_setup` 

SET 

`bank_name` = '".addslashes(trim($_POST['bank_name']))."',
`accounter_name` = '".addslashes(trim($_POST['account_name']))."',
`account_no` = '".addslashes(trim($_POST['account_no']))."',
`bank_branch` = '".addslashes(trim($_POST['branch']))."',
`mobile_telphone_no` = '".addslashes(trim($_POST['contactno']))."',
`email_id` = '".addslashes(trim($_POST['emailid']))."'

WHERE `bank_id` = '".addslashes($_POST['id'])."' ");
$query_ms->execute();

if($query_ms){?>
<script> alert("Bank Account Update is >> Successfully Done !!"); window.location="setup_bank_info.php?menu=2&id=<?php print $_POST['id']; ?>&submit=Search&q=update"; </script>
<?php
	}	//close second if brace
else{?>
<script> alert("Form Save Failed."); </script>
<?php
	}	

		} // NUMBER OF ROWS
	
	} // UPDATE END
?>	
	
<script language="javascript">
function confirmtest(id,filename){ 
	var x = window.confirm("Are you sure to delete it?")
	if(x){
		location.replace('setup_bank_info.php?menu=2&do=delete&confirm=yes&id=' + id + '&page=' + filename);
	}else{
	 
	}

}
</script>


<?php
if(!empty($_GET['do']) and $_GET['do'] == 'delete' and !empty($_GET['confirm']) and $_GET['confirm'] == 'yes' and !empty($_GET['id'])){
	
$delete = $conn->prepare("delete from `bank_setup` where `bank_id` = '".addslashes($_GET['id'])."' ");
$delete->execute();
?>

<script>
	alert('Bank Account Delete is:- Successfully Done');
	location.replace('setup_bank_info.php?menu=2');
</script>
        
<?php } ?>
     
        
<!-- /.box-header -->
<div class="box-body">
<div class="row">
<div class="col-md-12">
<div class="table-responsive">

<form action="setup_bank_info.php?menu=2" method="post">
   
<input required class="form-control" value="<?php echo $_GET['id']; ?>" type="hidden" name="id" id="id" />

<table class="table table-bordered table-striped">
            
		<?php
			if(!empty($fetch_member['bank_name'])){
				$bank_name = addslashes($fetch_member['bank_name']);
			}elseif(!empty($_POST['bank_name'])){
				$bank_name = addslashes($_POST['bank_name']);
			}else{
				$bank_name = '';
			}
		?>
<tr>
	<th>Bank Name: </th>
    <td><input required class="form-control input-sm" type="text" name="bank_name" id="bank_name" value="<?php echo $bank_name; ?>" autofocus /></td>
    
    
    
		<?php
			if(!empty($fetch_member['accounter_name'])){
				$account_name = addslashes($fetch_member['accounter_name']);
			}elseif(!empty($_POST['account_name'])){
				$account_name = addslashes($_POST['account_name']);
			}else{
				$account_name = '';
			}
		?>
        
        
	 <th> A/c Name: </th>
	 <td><input required class="form-control input-sm" type="text" name="account_name" id="account_name" value="<?php echo $account_name; ?>"  /></td>
</tr>
      

		<?php
			if(!empty($fetch_member['account_no'])){
				$account_no = addslashes($fetch_member['account_no']);
			}elseif(!empty($_POST['account_no'])){
				$account_no = addslashes($_POST['account_no']);
			}else{
				$account_no = '';
			}
		?>
        
        
<tr>        
	 <th>A/c No: </th>
     <td><input required class="form-control input-sm" type="text" name="account_no" id="account_no" value="<?php echo $account_no; ?>" /></td>

		<?php
			if(!empty($fetch_member['bank_branch'])){
				$branch = addslashes($fetch_member['bank_branch']);
			}elseif(!empty($_POST['branch'])){
				$branch = addslashes($_POST['branch']);
			}else{
				$branch = '';
			}
		?>
        
	 <th>Branch: </th>
     <td><input required class="form-control input-sm" type="text" name="branch" id="branch" value="<?php echo $branch; ?>" /></td>
</tr>
     

		<?php
			if(!empty($fetch_member['mobile_telphone_no'])){
				$contactno = addslashes($fetch_member['mobile_telphone_no']);
			}elseif(!empty($_POST['contactno'])){
				$contactno = addslashes($_POST['contactno']);
			}else{
				$contactno = '';
			}
		?>
<tr>    
	<th> Mobile: </th>
    <td><input required class="form-control  input-sm" type="text" name="contactno" id="contactno" value="<?php echo $contactno; ?>" /></td>  
     

		<?php
			if(!empty($fetch_member['email_id'])){
				$emailid = addslashes($fetch_member['email_id']);
			}elseif(!empty($_POST['emailid'])){
				$emailid = addslashes($_POST['emailid']);
			}else{
				$emailid = '';
			}
		?>
        
        	
     <th>Email: </th>
     <td><input type="email" class="form-control input-sm" name="emailid" id="emailid" value="<?php echo $emailid; ?>" /></td>
</tr>


		<?php
			/*if(!empty($fetch_member['acc_cat'])){
				$acc_cat = addslashes($fetch_member['acc_cat']);
			}elseif(!empty($_POST['acc_cat'])){
				$acc_cat = addslashes($_POST['acc_cat']);
			}else{
				$acc_cat = '';
			}*/
		?>
        
<tr>   
	<?php /*<th> A/c Type: </th>
    <td><select required class="form-control" style="width:300px;" name="acc_cat" id="acc_cat">
			<option value="">--- Select One ---</option>
			
			<option <?php if($acc_cat=='Deposit'){?> selected="selected" <?php } ?> value="Deposit"> Deposit A/c </option>
            <option <?php if($acc_cat=='Current'){?> selected="selected" <?php } ?> value="Current"> Current A/c </option>
			<option <?php if($acc_cat=='CC'){?> selected="selected" <?php } ?> value="CC"> CC A/c </option>
			
		</select> </td>*/ ?>
    
    <td colspan=4><input type="submit" name="submit" class="btn btn-success" value="<?php if(!empty($_GET['q']) and $_GET['q']=='update'){ print "Update Data"; }else{ print "Save Data"; } ?>" /> </td> 
</tr>

</form>
    
</table>

<style>
a{
text-decoration:none;
}
#example2 tr td { border:1px solid #CCCCCC; !important; }
#example2 tr th { border:1px solid #CCCCCC; !important; }
</style>

<table id="example2" class="table table-bordered table-striped">

<thead>
  <tr>
	<th style="text-align:center;"> Action </th>
	<th style="text-align:center;"> ID </th>
	<th style="text-align:center;"> Operator </th>
	<th style="text-align:center;"> Bank Name</th>
	<th style="text-align:center;"> A/c Name</th>
	<th style="text-align:center;"> A/c No </th>
	<th style="text-align:center;"> Branch </th>
	<th style="text-align:center;"> Mobile </th>
	<th style="text-align:center;"> Email </th>
  </tr>
</thead>
    
<tbody>

<?php   
$sql = $conn->prepare("SELECT A.*, `username` AS `f_name` FROM `bank_setup` A LEFT JOIN `admins` B ON (A.`loger` = B.`id`) ORDER BY A.`bank_name` ASC ");
$sql->execute();
if($sql->rowCount() > 0){
$select_item = $sql->fetchAll(PDO::FETCH_ASSOC);	
foreach($select_item AS $fetch){
?>                     
     
<tr>
	<td style="text-align:center;"> 
	<?php if($fetch_operator['can_edit'] == '1'){ ?> 
		<a class="btn btn-success btn-xs" href="setup_bank_info.php?id=<?php echo $fetch['bank_id']; ?>&menu=2&q=update"> <i class="fa fa-edit"></i> </a> 
		&nbsp; &nbsp; 
	<?php } ?>
	
	<?php if($fetch_operator['can_delete'] == '1'){ ?>	
		<a class="btn btn-danger btn-xs" href="javascript:confirmtest('<?php echo $fetch['bank_id']; ?>');"> <i class="fa fa-trash-o"></i> </a>
	<?php } ?>	
	</td>

	<?php if(!empty($_GET['id']) and $_GET['id'] == $fetch['bank_id']){ ?>
	<td style="color:#008000; font-weight:bold; font-size:18px; text-align:center;"><?php echo $fetch['bank_id']; ?></td>
	<?php }else{ ?>
	<td style="text-align:center;"><?php echo $fetch['bank_id']; ?></td>
	<?php } ?>

	<td style="text-align:left;"><?php echo $fetch['f_name']; ?></td>

	<td style="text-align:left;"><?php echo $fetch['bank_name']; ?></td>

	<td style="text-align:left;"><?php echo $fetch['accounter_name']; ?></td>

	<td style="text-align:left;"><?php echo $fetch['account_no']; ?></td>

	<td style="text-align:left;"><?php echo $fetch['bank_branch']; ?></td>
	
	<td style="text-align:left;"><?php echo $fetch['mobile_telphone_no']; ?></td>
	
	<td style="text-align:left;"><?php echo $fetch['email_id']; ?></td>
</tr>     

<?php } // while 

}else{ 
?>

<tr>
	<th class="danger" colspan="9"> Sorry ! data not available. </th>
</tr>

<?php } ?>
  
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