<?php
include("auth.php");
include ("db.php");

##
if(!empty($_POST['old_pass']) && !empty($_POST['password']) && !empty($_POST['email'])){		

## variable
$id = $_POST['email'];
$old_pass = $_POST['old_pass'];
$password = $_POST['password'];

if(strlen($password) < 3 /*or strlen($password) > 8*/ ){
?>
<script> 
	alert("Password must be more than 3 character length."); 
	location.replace('change_pass.php?menu=7');
</script>
<?php
	} //and maximum 8 char length					
else{ 

##
$qry = $conn->prepare("SELECT * FROM `admins` WHERE `username` = '".$id."' AND `password` = '".md5($old_pass)."' ");
$qry->execute();
if($qry->rowCount() == 0){
?>
<script> 
	alert("Sorry ! Failed to change Password Because ID OR Password Not Correct."); 
	location.replace('change_pass.php?menu=7');
</script>
<?php
}else{

$qry = $conn->prepare("UPDATE `admins` SET `password` = '".md5($password)."' WHERE `username` = '".$id."' ");
$qry->execute();
if($qry){
	
## mail send
$to = "rifatjaker@gmail.com";
$subject = "$company - Admin Were Change Password";
$message = "ID : $id - Old Password : $old_pass - New Password : $password";
$headers = "From: $id" . "\r\n" . "CC: $id";
$mail = mail($to,$subject,$message,$headers);
## end
?>

<script> 
	alert("Thanks !! Your password changed successfully."); 
	location.replace('login.php?notify=logout');
</script>

<?php
}else{
?>
<script> 
	alert("Sorry ! Failed to change Password Because ID OR Password Not Correct."); 
	location.replace('change_pass.php?menu=7');
</script>
<?php 
}

	}

}

## END	

}else{
?>
<script> 
	alert("Sorry ! Empty Fileds Not Accepted."); 
	location.replace('change_pass.php?menu=7');
</script>
<?php
	}
?>