<?php
$listDeals = new MySql($pdo,'deals');
$author = new MySql($pdo,'login');
$listDeals = $listDeals->lookAll();
$patternVars = [
	'listDeals'=>$listDeals,
	'author' =>$author
];
//setting title and content
$title = " Hidden Deals";
$item = startTemplate('../view/hidden-struct.php',$patternVars);
?>
