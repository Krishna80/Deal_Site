<?php
$title = "Add Account";
if (isset($_POST['submit'])){
	unset($_POST['submit']);
	$addStaff = new MySql($pdo,'login');
	$addStaff->protect($_POST);
}
//setting title and content
$item = startTemplate('../view/addstaff-struct.php',[]);
?>