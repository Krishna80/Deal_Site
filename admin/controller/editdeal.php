<?php
$updeal = new MySQl($pdo,'deals');
$cateG = new MySql($pdo,'categories');
$accords = $cateG->lookAll();
$pact = $updeal->look('id',$_GET['id'])->fetch();
$patternVars =[
	'accords'=>$accords,
	'pact'=>$pact
];
if (isset($_POST['submit'])) {
	
	unset($_POST['submit']);

	$accords=$updeal->protect($_POST,'id');
}
//setting title and content
$title='Edit Deal';
$item=startTemplate('../view/editdeal-struct.php',$patternVars);
?>