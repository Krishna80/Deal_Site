<?php
$offiDeal = new MySql($pdo,'deals');
$listdealM = new MySql($pdo,'categories');

$accords = $offiDeal->look('categoryId',3);
$patternVars =[
'accords'=>$accords,
'listdealM'=>$listdealM
];


$title = "Office Deal";
$item = startTemplate('../view/office-struct.php',$patternVars);