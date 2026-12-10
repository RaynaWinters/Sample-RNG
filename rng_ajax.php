
<?php 
include ("../../../../../wp-config.php");
$Briardbc = @mysqli_connect (DB_HOST_dmt, DB_USER_dmt, DB_PASSWORD_dmt, DB_NAME_dmt) OR die ('Could not connect to MySQL: ' . mysqli_connect_error());
include ("DMTools.php");
$code = GenerateString() . GenerateString() . GenerateString() . GenerateString() . GenerateString() . GenerateString();
?>

