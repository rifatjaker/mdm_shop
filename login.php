<?php
//Start session
 session_start();
 // include db
 include("db.php");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php print $company; ?></title>
  <link rel="icon" type="image/png" href="favicon.ico"/>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
    <!-- DataTables -->
  <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <!-- daterange picker -->
  <link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <!-- bootstrap datepicker -->
  <link rel="stylesheet" href="bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
    <!-- iCheck -->
  <link rel="stylesheet" href="plugins/iCheck/square/blue.css">
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="plugins/iCheck/all.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="bower_components/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css">
  <!-- Bootstrap time Picker -->
  <link rel="stylesheet" href="plugins/timepicker/bootstrap-timepicker.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="bower_components/select2/dist/css/select2.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/login_style.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition login-page">

<style>
.login-box-body, .register-box-body {
    background: #f1efef !important;
}
</style>  
  
  <!-- /.login-logo -->
  <div class="login-box">
    <h2>User Login</h2>
    <img src="logo.jpg" alt="logo.jpg">

    <form class="form" method="POST" action="login-exec.php">
	<input type="hidden" name="redirection" value="<?php if(!empty($_GET['notify']) && $_GET['notify']=='logout'){ print $_SERVER['HTTP_REFERER']; }else{ print "admin.php"; } ?>">
      <div class="form-group has-feedback">
	      <span class="glyphicon glyphicon-user form-control-feedback"></span>
        <input required type="text" name = "email" value="" class="form-control" placeholder="ব্যবহারকারীর নাম...">
      </div>
      <div class="form-group has-feedback">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        <input required type="password" name= "password" placeholder="পাসওয়ার্ড..." class="form-control" />
      </div>

    <div class="social-auth-links text-center">
 <?php
if( isset($_SESSION['MDMSHOP_MILLS_MANAGEMENT']) && is_array($_SESSION['MDMSHOP_MILLS_MANAGEMENT']) && count($_SESSION['MDMSHOP_MILLS_MANAGEMENT']) >0 ) {
	foreach($_SESSION['MDMSHOP_MILLS_MANAGEMENT'] as $msg) { ?>
		<div class="panel-heading"> 
			<h3 class="panel-title" style="text-align:center;">
			<font color="red"> <?php echo $msg; ?> </font></h3>
		</div> 
<?php }

unset($_SESSION['MDMSHOP_MILLS_MANAGEMENT']);
}
?>

<?php if(!empty($_GET['notify']) and $_GET['notify']=='logout'){ ?> 
<div class="social-auth-links text-center">
	<h3 class="panel-title" style="text-align:center;">
	<font color="red"> ব্যবহারকারী সফ্টওয়্যার থেকে সফলভাবে লগ আউট হয়েছেন । </font></h3>
</div>
<?php } ?>    

<!--#################################-->  

<?php if(!empty($_GET['notify']) and $_GET['notify']=='lf'){ ?> 
<div class="social-auth-links text-center">
 	<h3 class="panel-title" style="text-align:center;">
	<font color="red"> লগইন ব্যর্থ ! দয়া করে আপনার ব্যবহারকারী নাম এবং পাসওয়ার্ড চেক করুন।</font></h3>
 </div>
<?php } ?>

<!--#################################--> 

<?php if(!empty($_GET['notify']) and $_GET['notify']=='ad'){ ?> 
	<div class="social-auth-links text-center">
	<h3 class="panel-title" style="text-align:center;">
	<font color="red"> প্রবেশাধীকার সংরক্ষিত ! আপনার প্রবেশের অনুমতি নেই। পুনরায় চেষ্টা করুন। </font></h3>
    </div>

<?php } ?>

      <div class="row">
        <!-- /.col -->
        <div class="col-sm-12 text-left">
         <button type="submit" name="submit" id="Sign In">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            Sign In
          </button>
        </div>
        <!-- /.col -->
      </div>
 


    </div>
   </form>
  </div>
  <!-- /.login-box-body -->

<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' /* optional */
    });
  });
</script>
</body>
</html>