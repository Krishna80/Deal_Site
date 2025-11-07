<?php
if(isset($_POST['submit'])){
	$adEnq = new MySql($pdo,'enquiry');
	unset($_POST['submit']);
	$adEnq->push($_POST);
	//alert text for customer
	echo '<script type="text/javascript">alert("Thanks for you enquiry.");</script>';
}
$title = 'Enquiry';
$item = startTemplate('../view/enqiries-struct.php',[]);