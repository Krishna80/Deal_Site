<?php
$furnDeal = new MySql($pdo,'deals');
$listDealM = new MySql($pdo,'categories');

$accords = $furnDeal->look('categoryId',2);
$patternVars =[
'accords'=>$accords,
'listDealM'=>$listDealM
];

$title = "Furniture Deal";
$item = startTemplate('../view/furniture-struct.php',$patternVars);

