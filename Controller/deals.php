<?php

$listDeals=new MySql($pdo,'deals');
$listDealM=new MySql($pdo,'categories');

$accords = $listDeals->lookAll();
$patternVars =[
	'accords'=>$accords,
	'listDealM'=>$listDealM
];

$title = "Del's Deals";
$item = startTemplate('../view/deals-struct.php',$patternVars);


?>