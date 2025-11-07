<?php
$furnDeal = new MySql($pdo,'deals');
$listDealM = new MySql($pdo,'categories');

$accords = $furnDeal->look('categoryId',8);
$patternVars =[
'accords'=>$accords,
'listDealM'=>$listDealM
];

$title = "Gaming Deal";
$item = startTemplate('../view/gaming-struct.php',$patternVars);

?>